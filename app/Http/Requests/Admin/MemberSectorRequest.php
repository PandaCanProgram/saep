<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class MemberSectorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    /** @return array<string, array<int, string|Unique>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('member_sectors', 'name')->ignore($this->route('memberSector'))],
            'active_count' => ['required', 'integer', 'between:0,1000000000'],
            'sort_order' => ['required', 'integer', 'between:0,999'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['name.unique' => 'This work sector already exists.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['active_count' => 'active member count', 'sort_order' => 'display order'];
    }
}
