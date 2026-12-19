<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** Sanitiza e normaliza os dados ANTES de validar. */
    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;

        $this->merge([
            'title' => $clean($this->input('title')),
            'author' => $clean($this->input('author')),
            'genre' => $clean($this->input('genre')),
            // ISBN sem hífens/espaços e com X maiúsculo
            'isbn' => is_string($this->input('isbn'))
                ? strtoupper(preg_replace('/[\s-]/', '', $this->input('isbn')))
                : $this->input('isbn'),
            'price' => $this->normalizePrice($this->input('price')),
        ]);
    }

    /** Aceita "49,90", "49.90" e "1.234,56" e devolve o formato do banco ("1234.56"). */
    private function normalizePrice(mixed $price): mixed
    {
        if (! is_string($price)) {
            return $price;
        }

        $price = trim($price);

        return str_contains($price, ',')
            ? str_replace(',', '.', str_replace('.', '', $price))
            : $price;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => [
                'required',
                'regex:/^(\d{9}[\dX]|\d{13})$/',
                Rule::unique('books', 'isbn')->ignore($this->route('book')),
            ],
            'genre' => ['required', 'string', 'max:100'],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:'.(now()->year + 1)],
            'price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'copies' => ['required', 'integer', 'min:0', 'max:100000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'isbn.regex' => 'O ISBN deve ter 10 ou 13 dígitos (hífens são aceitos).',
            'isbn.unique' => 'Já existe um livro cadastrado com este ISBN.',
            'cover.image' => 'A capa deve ser uma imagem.',
            'cover.mimes' => 'A capa deve ser JPG, PNG ou WebP.',
            'cover.max' => 'A capa deve ter no máximo 2 MB.',
            'price.numeric' => 'Informe o preço no formato 49,90.',
        ];
    }
}
