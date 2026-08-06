<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Biblioteca;

class BibliotecaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Biblioteca::create([
            'nome' => 'O Príncipe',
            'categoria' => 'Política / Filosofia',
            'ano_publicacao' => 1532,
            'valor' => 39.90,
        ]);

        Biblioteca::create([
            'nome' => 'Clean Code',
            'categoria' => 'Tecnologia / Programação',
            'ano_publicacao' => 2008,
            'valor' => 89.90,
        ]);

        Biblioteca::create([
            'nome' => 'Redes de Computadores',
            'categoria' => 'Tecnologia / Redes',
            'ano_publicacao' => 2011,
            'valor' => 145.00,
        ]);
    }
}
