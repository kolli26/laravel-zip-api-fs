<?php

namespace App\Http\Requests;

use App\Models\County;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCountyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $county = $this->route('county');

        return $county instanceof County && ($this->user()?->can('update', $county) ?? false);
    }

    public function rules(): array
    {
        $county = $this->route('county');

        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('counties', 'name')->ignore($county?->id),
            ],
        ];
    }
}
