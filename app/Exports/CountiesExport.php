<?php

namespace App\Exports;

use App\Models\County;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CountiesExport implements FromCollection, WithHeadings
{
    public function __construct(private readonly string $search = '')
    {
    }

    public function collection(): Collection
    {
        return County::query()
            ->withCount('cities')
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->orderBy('name')
            ->get()
            ->map(fn (County $county) => [
                $county->name,
                $county->cities_count,
                optional($county->created_at)->toDateTimeString(),
            ]);
    }

    public function headings(): array
    {
        return ['Megye', 'Városok száma', 'Létrehozva'];
    }
}
