<?php

namespace App\Http\Requests;

use App\Models\ZipCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateZipCodeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $zipCode = $this->route('zip_code') ?? $this->route('zipCode');

        return $zipCode instanceof ZipCode && ($this->user()?->can('update', $zipCode) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $countyId = $this->input('county_id');

        return [
            'zip_code' => ['required', 'digits:4'],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id')->when(
                    ! empty($countyId),
                    fn ($rule) => $rule->where('county_id', $countyId)
                ),
            ],
        ];
    }
}
