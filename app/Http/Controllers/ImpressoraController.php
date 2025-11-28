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
            'marca' => 'required|string|max:255',
            'tipo'  => 'required|string|max:255',
            'multi' => 'nullable|boolean',
            'datacad' => 'required|date',
            'foto'  => 'nullable|image|max:5120',
            'price' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('impressoras', 'public');
        }

        Impressora::create($data);

        return redirect()->route('impressoras.index')
            ->with('success', 'Impressora criada com sucesso!');
    }

    public function show(Impressora $impressora)
    {
        $user = Auth::user();

        $userFavorites = $user
            ? $user->favorites()->pluck('impressora_id')->toArray()
            : [];

        return view('impressoras.show', compact('impressora', 'userFavorites'));
    }

    public function edit(Impressora $impressora)
    {
        return view('impressoras.edit', compact('impressora'));
    }

    public function update(Request $request, Impressora $impressora)
    {
        $data = $request->validate([
            'marca' => 'required|string|max:255',
            'tipo'  => 'required|string|max:255',
            'multi' => 'nullable|boolean',
            'datacad' => 'required|date',
            'foto'  => 'nullable|image|max:5120',
            'price' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('impressoras', 'public');
        }

        $impressora->update($data);

        return redirect()->route('impressoras.index')
            ->with('success', 'Impressora atualizada com sucesso!');
    }

    public function destroy(Impressora $impressora)
    {
        $impressora->delete();

        return redirect()->route('impressoras.index')
            ->with('success', 'Impressora removida com sucesso!');
    }
}