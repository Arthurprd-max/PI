<?php

namespace App\Http\Controllers;

use App\Models\Saida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaidaController extends Controller
{
    public function store(Request $request)
    {
        $dados = $request->validate([
            'descricao' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date',
        ]);

        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        $usuario->saidas()->create($dados);

        return response()->json([
            'message' => 'Saída cadastrada com sucesso!'
        ], 201);
    }
}
