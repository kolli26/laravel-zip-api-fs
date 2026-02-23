<?php

namespace App\Http\Controllers;

use App\Exports\CitiesExport;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;
use App\Models\City;
use App\Models\County;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $cities = City::query()
            ->with(['county'])
            ->withCount('zipCodes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('county', fn ($countyQuery) => $countyQuery->where('name', 'like', "%{$search}%"));
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('cities.index', [
            'cities' => $cities,
            'search' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', City::class);

        return view('cities.create', [
            'counties' => County::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreCityRequest $request)
    {
        $this->authorize('create', City::class);

        City::create($request->validated());

        return redirect()->route('cities.index')->with('status', 'Város sikeresen létrehozva.');
    }

    public function edit(City $city)
    {
        $this->authorize('update', $city);

        return view('cities.edit', [
            'city' => $city,
            'counties' => County::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateCityRequest $request, City $city)
    {
        $city->update($request->validated());

        return redirect()->route('cities.index')->with('status', 'Város sikeresen módosítva.');
    }

    public function destroy(City $city)
    {
        $this->authorize('delete', $city);

        $city->delete();

        return redirect()->route('cities.index')->with('status', 'Város törölve.');
    }

    public function exportCsv(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        return Excel::download(new CitiesExport($search), 'varosok.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $cities = City::query()
            ->with(['county'])
            ->withCount('zipCodes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('county', fn ($countyQuery) => $countyQuery->where('name', 'like', "%{$search}%"));
            })
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('exports.cities-pdf', [
            'cities' => $cities,
            'search' => $search,
        ]);

        return $pdf->download('varosok.pdf');
    }
}
