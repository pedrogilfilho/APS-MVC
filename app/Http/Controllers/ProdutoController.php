<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;

class ProdutoController extends Controller
{
        public function index()
    {
        $produtos = Produto::all();
        return view("produtos", compact("produtos"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|max:255',
            'descricao' => 'required',
            'preco' => 'required|numeric|min:0.01',
        ]);

        Produto::create($validated);

        return redirect('/produtos')->with('success', 'Produto cadastrado com sucesso!');
    }
}
