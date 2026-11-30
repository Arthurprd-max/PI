<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntradaController extends Controller
{
    public function index()
    {
        $entradas = Auth::user()->entradas()
            ->latest()
            ->get();

        $totalEntradas = $entradas->sum('valor');

        return view('tela-primaria', compact('entradas', 'totalEntradas'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:fixa,variavel',
            'data' => 'required|date',
        ]);

        Auth::user()->entradas()->create($dados);

        return redirect()->route('entradas.index')->with('success', 'Entrada cadastrada com sucesso!');
    }
}
