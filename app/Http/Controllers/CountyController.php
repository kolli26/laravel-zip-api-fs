<?php

namespace App\Http\Controllers;

use App\Exports\CountiesExport;
use App\Http\Requests\StoreCountyRequest;
use App\Http\Requests\UpdateCountyRequest;
use App\Models\County;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CountyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $counties = County::query()
            ->withCount('cities')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('counties.index', [
            'counties' => $counties,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', County::class);

        return view('counties.create');
    }

    public function store(StoreCountyRequest $request)
    {
        $this->authorize('create', County::class);

        County::create($request->validated());

        return redirect()->route('counties.index')->with('status', 'Megye sikeresen létrehozva.');
    }

    public function edit(County $county)
    {
        $this->authorize('update', $county);

        return view('counties.edit', [
            'county' => $county,
        ]);
    }

    public function update(UpdateCountyRequest $request, County $county)
    {
        $county->update($request->validated());

        return redirect()->route('counties.index')->with('status', 'Megye sikeresen módosítva.');
    }

    public function destroy(County $county)
    {
        $this->authorize('delete', $county);

        $county->delete();

        return redirect()->route('counties.index')->with('status', 'Megye törölve.');
    }

    public function exportCsv(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        return Excel::download(new CountiesExport($search), 'megyek.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $counties = County::query()
            ->withCount('cities')
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('exports.counties-pdf', [
            'counties' => $counties,
            'search' => $search,
        ]);

        return $pdf->download('megyek.pdf');
    }
}
