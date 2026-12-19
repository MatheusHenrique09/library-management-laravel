<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;
        $cpf = is_string($this->input('cpf')) ? preg_replace('/\D/', '', $this->input('cpf')) : null;

        $this->merge([
            'name' => $clean($this->input('name')),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : null,
            'phone' => $clean($this->input('phone')),
            'cpf' => $cpf === '' ? null : $cpf,
        ]);
    }

    public function rules(): array
    {
        $id = $this->route('customer');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($id)],
            'phone' => ['required', 'string', 'regex:/^[\d\s()+-]{8,20}$/'],
            'cpf' => ['nullable', 'digits:11', Rule::unique('customers', 'cpf')->ignore($id)],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Já existe um cliente com este e-mail.',
            'phone.regex' => 'Informe um telefone válido, ex.: (11) 91234-5678.',
            'cpf.digits' => 'O CPF deve ter 11 dígitos.',
            'cpf.unique' => 'Já existe um cliente com este CPF.',
        ];
    }
}
