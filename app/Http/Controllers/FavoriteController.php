<?php

namespace App\Http\Controllers;

use App\Models\Impressora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Exibe as impressoras favoritas do usuário.
     */
public function index()
{
    $impressoras = Auth::user()
        ->impressorasFavoritas()
        ->paginate(9);

    return view('favorites.index', compact('impressoras'));
}

public function toggle(Impressora $impressora)
{
    Auth::user()
        ->impressorasFavoritas()
        ->toggle($impressora->id);

    return back()->with('success', 'Lista de favoritos atualizada!');
}

}
