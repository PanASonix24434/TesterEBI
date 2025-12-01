<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CodeMasterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('code_master')?->id;

        return [
            'parent_id'   => ['nullable', 'uuid', 'exists:code_masters,id'],
            'parent_name' => ['nullable', 'string', 'max:255'],

            'type'        => ['required', 'string', 'max:255'],

            'code'        => [
                'nullable', 'string', 'max:255',
                // unique per type (ignore self on update)
                Rule::unique('code_masters', 'code')
                    ->where('type', $this->input('type'))
                    ->ignore($id),
            ],

            'name'        => ['required', 'string', 'max:255'],
            'name_ms'     => ['nullable', 'string', 'max:255'],

            'order'       => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['boolean'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
