<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChirpController extends Controller
{
    /**
     * Armazena um novo chirp no banco de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validação: garante que a mensagem não seja vazia e não seja gigante
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        // 2. Criação: associa o chirp ao usuário logado
        // Importante: Isso assume que você já criou o Model Chirp e a relação no User
        $request->user()->chirps()->create($validated);

        // 3. O SEGREDO: Redireciona de volta para a home
        // Isso evita a tela preta com {"status":"sucesso"}
        return redirect()->back()->with('success', 'Chirp postado com sucesso!');
    }
}