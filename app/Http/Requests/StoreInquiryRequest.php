<?php

namespace App\Http\Requests;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->route('company') instanceof Company) {
            abort_unless(Company::visible()->whereKey($this->route('company')->id)->exists(), 404);
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => $this->routeIs('group.inquiry') ? ['required', 'integer'] : ['exclude'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'string', 'max:0'],
            'consent' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'company_id.required' => 'Silakan pilih perusahaan tujuan.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal harus 10 karakter.',
            'consent.accepted' => 'Silakan centang persetujuan penggunaan data.',
        ];
    }
}
