<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntradaController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        $entradas = $usuario->entradas()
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

        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        $usuario->entradas()->create($dados);

        return redirect()->route('tela-primaria')
            ->with('success', 'Entrada cadastrada com sucesso!');
    }
}
