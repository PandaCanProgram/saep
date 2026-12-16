<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SubOrganizationOfficerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'role' => ['required', 'string', 'max:150'],
            'term_start' => ['nullable', 'required_with:term_end', 'integer', 'between:1950,2100'],
            'term_end' => ['nullable', 'required_with:term_start', 'integer', 'between:1950,2100', 'gte:term_start'],
            'sort_order' => ['required', 'integer', 'between:0,999'],
            'is_visible' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['role' => 'position', 'sort_order' => 'display order', 'image' => 'profile photo'];
    }
}
