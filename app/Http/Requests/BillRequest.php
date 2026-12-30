<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            // Kosong berarti seluruh anggota aktif.
            'member_id' => ['nullable', Rule::exists('members', 'id')->where('organization_id', $this->user()->organization_id)],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'due_date' => ['required', 'date'],
        ];
    }
}
