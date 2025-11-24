<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use Illuminate\Http\Request;

class FilmeController extends Controller
{
    public function index()
    {
        $filmes = Filme::all();
        return view('filmes.index', compact('filmes'));
    }

    public function create()
    {
        return view('filmes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'genero' => 'required|string|max:100',
            'ano_lancamento' => 'required|integer|min:1900|max:' . date('Y'),
            'descricao' => 'nullable|string'
        ]);

        Filme::create($request->all());

        return redirect()->route('filmes.index')
                         ->with('success', 'Filme cadastrado com sucesso!');
    }
}