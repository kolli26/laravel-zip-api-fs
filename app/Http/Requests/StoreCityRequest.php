<?php

namespace App\Http\Requests;

use App\Models\City;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', City::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('cities', 'name')->where(fn ($query) => $query->where('county_id', $this->input('county_id'))),
            ],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
        ];
    }
}
