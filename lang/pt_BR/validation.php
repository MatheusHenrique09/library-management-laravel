<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'email' => 'Informe um e-mail válido.',
    'string' => 'O campo :attribute deve ser um texto.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'date' => 'O campo :attribute deve ser uma data válida.',
    'exists' => 'O valor selecionado em :attribute é inválido.',
    'unique' => 'Já existe um registro com este :attribute.',
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter no mínimo :min caracteres.',
    ],
    'max' => [
        'numeric' => 'O campo :attribute deve ser no máximo :max.',
        'string' => 'O campo :attribute deve ter no máximo :max caracteres.',
    ],
    'regex' => 'O formato do campo :attribute é inválido.',
    'attributes' => [
        'title' => 'título',
        'author' => 'autor',
        'isbn' => 'ISBN',
        'genre' => 'gênero',
        'publication_year' => 'ano de publicação',
        'price' => 'preço',
        'copies' => 'exemplares',
        'email' => 'e-mail',
        'password' => 'senha',
        'search' => 'busca',
    ],
];
