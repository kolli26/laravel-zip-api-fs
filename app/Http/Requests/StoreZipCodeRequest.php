<?php

namespace App\Http\Requests;

use App\Models\ZipCode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreZipCodeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', ZipCode::class) ?? false;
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
