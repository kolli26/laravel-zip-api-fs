<?php

namespace App\Http\Controllers;

use App\Exports\ZipCodesExport;
use App\Http\Requests\StoreZipCodeRequest;
use App\Http\Requests\UpdateZipCodeRequest;
use App\Mail\ZipCodesExportedMail;
use App\Models\ZipCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ZipCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $zipCodes = $this->filteredQuery($search)
            ->orderBy('zip_code')
            ->paginate(10)
            ->withQueryString();

        return view('zip-codes.index', [
            'zipCodes' => $zipCodes,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', ZipCode::class);

        return view('zip-codes.create', [
            'counties' => \App\Models\County::query()->orderBy('name')->get(['id', 'name']),
            'cities' => \App\Models\City::query()->with('county')->orderBy('name')->get(['id', 'name', 'county_id']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreZipCodeRequest $request)
    {
        $this->authorize('create', ZipCode::class);

        $data = $request->validated();

        $existing = ZipCode::query()
            ->where('zip_code', $data['zip_code'])
            ->where('city_id', $data['city_id'])
            ->exists();

        if ($existing) {
            throw ValidationException::withMessages([
                'zip_code' => 'Ez az irányítószám már létezik ehhez a városhoz.',
            ]);
        }

        ZipCode::create([
            'zip_code' => $data['zip_code'],
            'city_id' => $data['city_id'],
        ]);

        return redirect()->route('zip-codes.index')->with('status', 'Irányítószám sikeresen létrehozva.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ZipCode $zipCode)
    {
        return redirect()->route('zip-codes.edit', $zipCode);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ZipCode $zipCode)
    {
        $this->authorize('update', $zipCode);

        $zipCode->load('city.county');

        return view('zip-codes.edit', [
            'zipCode' => $zipCode,
            'counties' => \App\Models\County::query()->orderBy('name')->get(['id', 'name']),
            'cities' => \App\Models\City::query()->with('county')->orderBy('name')->get(['id', 'name', 'county_id']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateZipCodeRequest $request, ZipCode $zipCode)
    {
        $data = $request->validated();

        $exists = ZipCode::query()
            ->where('zip_code', $data['zip_code'])
            ->where('city_id', $data['city_id'])
            ->where('id', '!=', $zipCode->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'zip_code' => 'Ez az irányítószám már létezik ehhez a városhoz.',
            ]);
        }

        $zipCode->update([
            'zip_code' => $data['zip_code'],
            'city_id' => $data['city_id'],
        ]);

        return redirect()->route('zip-codes.index')->with('status', 'Irányítószám sikeresen módosítva.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ZipCode $zipCode)
    {
        $this->authorize('delete', $zipCode);

        $zipCode->delete();

        return redirect()->route('zip-codes.index')->with('status', 'Irányítószám törölve.');
    }

    public function exportCsv(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        return Excel::download(new ZipCodesExport($search), 'iranyitoszamok.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $zipCodes = $this->filteredQuery($search)
            ->orderBy('zip_code')
            ->get();

        $pdf = Pdf::loadView('exports.zip-codes-pdf', [
            'zipCodes' => $zipCodes,
            'search' => $search,
        ]);

        return $pdf->download('iranyitoszamok.pdf');
    }

    public function emailPdf(Request $request)
    {
        $validated = $request->validate([
            'recipient' => ['required', 'email', 'max:255'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));

        $zipCodes = $this->filteredQuery($search)
            ->orderBy('zip_code')
            ->get();

        $pdf = Pdf::loadView('exports.zip-codes-pdf', [
            'zipCodes' => $zipCodes,
            'search' => $search,
        ]);

        Mail::to($validated['recipient'])->send(
            new ZipCodesExportedMail($pdf->output(), $zipCodes->count(), $search)
        );

        return redirect()->route('zip-codes.index', ['search' => $search])
            ->with('status', 'Az export PDF elküldve e-mailben.');
    }

    private function filteredQuery(string $search)
    {
        return ZipCode::query()
            ->with(['city.county'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('zip_code', 'like', "%{$search}%")
                        ->orWhereHas('city', function ($cityQuery) use ($search) {
                            $cityQuery->where('name', 'like', "%{$search}%")
                                ->orWhereHas('county', function ($countyQuery) use ($search) {
                                    $countyQuery->where('name', 'like', "%{$search}%");
                                });
                        });
                });
            });
    }

}
