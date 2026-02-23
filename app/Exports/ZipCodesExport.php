<?php

namespace App\Exports;

use App\Models\ZipCode;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ZipCodesExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly string $search = '')
    {
    }

    public function collection(): Collection
    {
        return ZipCode::query()
            ->with(['city.county'])
            ->when($this->search !== '', function ($query) {
                $query->where(function ($searchQuery) {
                    $searchQuery->where('zip_code', 'like', "%{$this->search}%")
                        ->orWhereHas('city', function ($cityQuery) {
                            $cityQuery->where('name', 'like', "%{$this->search}%")
                                ->orWhereHas('county', function ($countyQuery) {
                                    $countyQuery->where('name', 'like', "%{$this->search}%");
                                });
                        });
                });
            })
            ->orderBy('zip_code')
            ->get()
            ->map(fn (ZipCode $zipCode) => [
                $zipCode->zip_code,
                data_get($zipCode, 'city.name'),
                data_get($zipCode, 'city.county.name'),
                optional($zipCode->created_at)->toDateTimeString(),
            ]);
    }

    public function headings(): array
    {
        return ['Irányítószám', 'Város', 'Megye', 'Létrehozva'];
    }
}
