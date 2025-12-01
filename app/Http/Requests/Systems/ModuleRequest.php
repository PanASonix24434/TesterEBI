<?php

// app/Http/Requests/Systems/ModuleRequest.php
namespace App\Http\Requests\Systems;

use Illuminate\Foundation\Http\FormRequest;

class ModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // add policy later if needed
    }

    public function rules(): array
    {
        return [
            'parent_id'       => ['nullable', 'uuid', 'exists:modules,id'],
            'name'            => ['required', 'string', 'max:150'],
            'name_eng'        => ['nullable', 'string', 'max:150'],
            'slug'            => ['required', 'string', 'max:150'],
            'url'             => ['required', 'string', 'max:255'],
            'icon'            => ['nullable', 'string', 'max:100'],
            'order'           => ['required', 'integer', 'min:0'],
            'is_active'       => ['boolean'],
            'is_menu'         => ['boolean'],
            'is_parent_menu'  => ['boolean'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_active'      => $this->boolean('is_active'),
            'is_menu'        => $this->boolean('is_menu'),
            'is_parent_menu' => $this->boolean('is_parent_menu'),
        ]);
    }
}
