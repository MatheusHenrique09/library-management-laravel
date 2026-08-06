<?php

namespace App\Http\Controllers;

use App\Models\Biblioteca;
use Illuminate\Http\Request;

class BibliotecaController extends Controller
{
    public function index()
    {
        $bibliotecas = Biblioteca::all();
        return view('biblioteca.index', ['bibliotecas' => $bibliotecas]);
    }

    public function create()
    {
        return view('biblioteca.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:55',
            'categoria' => 'required|string|max:55',
            'ano_publicacao' => 'required|integer',
            'valor' => 'required|numeric',
        ]);

        Biblioteca::create($request->all());
        return redirect()->route('bibliotecas-index')->with('success', 'Livro adicionado com sucesso!');
    }

    public function edit($id)
    {
        $bibliotecas = Biblioteca::findOrFail($id);
        return view('biblioteca.edit', ['bibliotecas' => $bibliotecas]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:55',
            'categoria' => 'required|string|max:55',
            'ano_publicacao' => 'required|integer',
            'valor' => 'required|numeric',
        ]);

        $biblioteca = Biblioteca::findOrFail($id);
        $biblioteca->update($request->all());

        return redirect()->route('bibliotecas-index')->with('success', 'Livro atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $biblioteca = Biblioteca::findOrFail($id);
        $biblioteca->delete();

        return redirect()->route('bibliotecas-index')->with('success', 'Livro excluído com sucesso!');
    }
}
