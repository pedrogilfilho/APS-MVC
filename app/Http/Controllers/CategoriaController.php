<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
        public function index()
    {
        $categorias = Categoria::all();
        return view("categorias", compact("categorias"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'required',
        ]);

        Categoria::create($validated);

        return redirect('/categorias')->with('success', 'Categoria cadastrada com sucesso!');
    }
}
