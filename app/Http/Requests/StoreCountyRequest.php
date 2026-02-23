<?php

namespace App\Http\Requests;

use App\Models\County;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCountyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', County::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('counties', 'name')],
        ];
    }
}
