<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $member = $this->route('member');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($member?->user_id)],
            'password' => [$member ? 'nullable' : 'required', 'string', 'min:8'],
            'member_number' => ['required', 'string', 'max:30', Rule::unique('members')->where('organization_id', $this->user()->organization_id)->ignore($member?->id)],
            'nim' => ['nullable', 'string', 'max:30'],
            'class_or_division' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'regex:/^[0-9+]{9,20}$/'],
            'join_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
