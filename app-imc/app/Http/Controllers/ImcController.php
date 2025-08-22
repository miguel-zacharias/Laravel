<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Certifique-se de importar o modelo User

class ImcController extends Controller
{
    // Exibe o formulário
    public function showForm()
    {
        return view('imc_form');
    }

    // Calcula o IMC e salva os dados no banco
    public function calculateImc(Request $request)
    {
        // Validação dos dados
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'peso' => 'required|numeric|min:1',
            'altura' => 'required|numeric|min:0.1',
        ]);

        // Recupera os dados
        $name = $request->input('name');
        $email = $request->input('email');
        $peso = $request->input('peso');
        $altura = $request->input('altura');

        // Calcula o IMC
        $imc = $peso / ($altura * $altura);

        // Salva os dados no banco de dados
        User::create([
            'name' => $name,
            'email' => $email,
            'peso' => $peso,
            'altura' => $altura,
            'imc' => $imc,
        ]);

        // Retorna a view com o resultado
        return view('imc_result', ['imc' => $imc]);
    }
}

