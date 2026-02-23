<?php

namespace App\Exports;

use App\Models\City;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CitiesExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly string $search = '')
    {
    }

    public function collection(): Collection
    {
        return City::query()
            ->with(['county'])
            ->withCount('zipCodes')
            ->when($this->search !== '', function ($query) {
                $query->where('name', 'like', "%{$this->search}%")
                    ->orWhereHas('county', fn ($countyQuery) => $countyQuery->where('name', 'like', "%{$this->search}%"));
            })
            ->orderBy('name')
            ->get()
            ->map(fn (City $city) => [
                $city->name,
                data_get($city, 'county.name'),
                $city->zip_codes_count,
                optional($city->created_at)->toDateTimeString(),
            ]);
    }

    public function headings(): array
    {
        return ['Város', 'Megye', 'Irányítószámok száma', 'Létrehozva'];
    }
}
