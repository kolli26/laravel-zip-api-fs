<?php

namespace App\Http\Requests;

use App\Models\City;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $city = $this->route('city');

        return $city instanceof City && ($this->user()?->can('update', $city) ?? false);
    }

    public function rules(): array
    {
        $city = $this->route('city');

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('cities', 'name')
                    ->where(fn ($query) => $query->where('county_id', $this->input('county_id')))
                    ->ignore($city?->id),
            ],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
        ];
    }
}
