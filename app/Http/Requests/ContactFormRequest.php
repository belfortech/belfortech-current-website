<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $serviceOptions = config('contact.service_options', []);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'service' => array_filter([
                'nullable',
                'string',
                'max:255',
                !empty($serviceOptions) ? Rule::in($serviceOptions) : null,
            ]),
            'message' => ['required', 'string', 'min:10'],
            'consent' => ['accepted'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitize($this->input('name')),
            'email' => $this->sanitize($this->input('email')),
            'phone' => $this->sanitize($this->input('phone')),
            'company' => $this->sanitize($this->input('company')),
            'service' => $this->sanitize($this->input('service')),
        ]);
    }

    private function sanitize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return trim(strip_tags($value));
    }
}
