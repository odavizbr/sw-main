<?php

namespace App\Http\Controllers;

use App\Models\Impressora;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Adiciona impressora ao carrinho
    public function add(Impressora $impressora)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$impressora->id])) {
            $cart[$impressora->id]['quantity']++;
        } else {
            $cart[$impressora->id] = [
                'id' => $impressora->id,
                'marca' => $impressora->marca,
                'tipo' => $impressora->tipo,
                'price' => $impressora->price,
                'quantity' => 1,
                'foto' => $impressora->foto
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');
    }

    // Mostra o carrinho
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Remove item
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }
}
