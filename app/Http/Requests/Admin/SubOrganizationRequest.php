<?php

namespace App\Http\Requests\Admin;

use App\Models\SubOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Rules\Unique;

class SubOrganizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    /** @return array<string, array<int, string|In|Unique>> */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', Rule::unique('sub_organizations')->ignore($this->route('subOrganization'))],
            'type' => ['required', Rule::in(SubOrganization::TYPES)],
            'preview_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:5000'],
            'leadership_label' => ['nullable', 'string', 'max:150'],
            'leadership_name' => ['nullable', 'string', 'max:255'],
            'contact_label' => ['nullable', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:60', 'regex:/^(?=.*[0-9])[+0-9\s().-]+$/'],
            'phone_number' => ['nullable', 'string', 'regex:/^\+?[0-9]{3,20}$/'],
            'location' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url:http,https', 'max:2048'],
            'social_links' => ['nullable', 'array:'.implode(',', SubOrganization::SOCIAL_PLATFORMS)],
            'sort_order' => ['required', 'integer', 'between:0,999'],
            'is_visible' => ['required', 'boolean'],
        ];
        foreach (SubOrganization::SOCIAL_PLATFORMS as $platform) {
            $rules['social_links.'.$platform] = ['nullable', 'url:http,https', 'max:2048'];
        }

        return $rules;
    }

    /** @return array<string, mixed> */
    public function organizationData(): array
    {
        $data = $this->validated();
        $data['social_links'] = array_filter($data['social_links'] ?? []);

        return $data;
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['type' => 'organization type', 'preview_description' => 'homepage description', 'sort_order' => 'display order', 'is_visible' => 'visibility'];
    }
}
