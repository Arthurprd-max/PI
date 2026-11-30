<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< HEAD
=======
use Illuminate\Support\Facades\Auth;
use App\Models\Entrada;
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0

class EntradaController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $mes = now()->month;
        $ano = now()->year;

        //Repete as rendas fixas no novo mês
        $entradasFixas = Entrada::where('ativa', true)->where('tipo', 'fixa')->get();

        foreach ($entradasFixas as $entrada) {
            $entrada->valoresMensais()->firtOrCreate(
                [
                    'mes' => $mes,
                    'ano' => $ano,
                ],
                [
                    'valor' => $entrada->valor,
                    'recebida' => false,
                ]
            );
        }
        //Buscar todas as entradas do mês.
        $entradasMensais = EntradaMensal::where('ativa', true)->with(['valoresMensais' => function ($query) use ($mes, $ano) {
            $query->where('mes', $mes)->where('ano', $ano);
        }])->get();
        //soma dos valores mensais.
        $totalEntradas = $entradasMensais->sum(function ($entrada) {
            return $entrada->valoresMensais->sum('valor');
        });
        return view('entradas', compact(
            'entrada',
            'totalEntradas',
            'mes',
            'ano'
=======
        // Busca somente as entradas do usuário logado.
        $entradas = Auth::user()->entradas()
            ->latest()
            ->get();

        // Soma os valores das entradas.
        $totalEntradas = $entradas->sum('valor');

        return view('entradas', compact(
            'entradas',
            'totalEntradas'
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0
        ));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:fixa,variavel',
        ]);

<<<<<<< HEAD
        $entrada = Entrada::create($dados);

        //Salva tambem o valor no mes atual.
        $entrada->valoresMensais()->create([
            'mes' => now()->month,
            'ano' => now()->year,
            'valor' => $entrada->valor,
            'recebida' => false,
        ]);
=======
        // Cadastra a entrada vinculada ao usuário logado.
        Auth::user()->entradas()->create($dados);
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0

        return redirect()->route('entradas.index')->with('success', 'Entrada cadastrada com sucesso!');
    }
<<<<<<< HEAD
    public function atualizarValor(Request $request, EntradaMensal $entrada)
    {
        $dados = $request->validate([
            'valor' => 'required|numeric|min:0.01',
            'mes' => 'required|integer|min:1|max:12',
            'ano' => 'required|integer|min:1900|max:2100',
        ]);

        $entrada->valoresMensais()->updateOrCreate(
            [
                'mes' => $dados['mes'],
                'ano' => $dados['ano']
            ],
            ['valor' => $dados['valor']]
        );
        return redirect()->route('entradas.index')->with('success', 'Valor atualizado com sucesso!');
    }
    public function recebida(EntradaMensal $entradaMensal)
    {
        $entradaMensal->update(['recebida' => !$entradaMensal->recebida]);

        return redirect()->route('entradas.index')->with('success', 'Situação atualizada com sucesso!');
    }
=======
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0
}
