<?php

namespace App\Http\Controllers;

use App\Models\Impressora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ImpressoraController extends Controller
{
    public function index()
    {
        $impressoras = Impressora::all();
        return view('impressoras.index', compact('impressoras'));
    }

    public function create()
    {
        return view('impressoras.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
    'marca' => 'required|max:50',
    'tipo' => 'required|max:30',
    'multi' => 'boolean',
    'datacad' => 'required|date',
    'foto' => 'nullable|image|max:2048',
]);

if ($request->hasFile('foto')) {
    $data['foto'] = $request->file('foto')->store('impressoras', 'public');
}

Impressora::create($data);

return redirect()->route('impressoras.index');

    }

  public function show(Impressora $impressora)
{
    $user = Auth::user();

    // Verifica se o usuário está logado e pega os favoritos dele
    $userFavorites = $user
        ? $user->favorites()->pluck('impressora_id')->toArray()
        : [];

    return view('impressoras.show', compact('impressora', 'userFavorites'));
}


    
}
