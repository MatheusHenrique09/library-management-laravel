<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biblioteca extends Model
{
    use HasFactory;

    // Nome da tabela (caso não seja o padrão 'bibliotecas')
    protected $table = 'bibliotecas';

    // Permite a criação em massa dos campos pelo Seeder e formulários
    protected $fillable = [
        'nome',
        'categoria',
        'ano_publicacao',
        'valor',
    ];
}
