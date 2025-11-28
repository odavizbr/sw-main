<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Impressora; // ✔ IMPORTAÇÃO CORRETA
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Lista pedidos do usuário.
     */
    public function index()
    {
        $orders = Auth::user()
            ->orders()
            ->with('items.impressora') // ✔ carregar impressoras nos itens
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Exibe um pedido específico.
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Acesso não autorizado.');
        }

        // Carrega cada item com sua impressora
        $order->load('items.impressora'); // ✔ corrigido

        return view('orders.show', compact('order'));
    }

    /**
     * Criar pedido rápido.
     */
    public function fast(Impressora $impressora)
    {
        $user = Auth::user();

        $order = $user->orders()->create([
            'status' => 'pendente',
            'total' => $impressora->valor,
        ]);

        // Registrar item no pedido
        $order->items()->create([
            'impressora_id' => $impressora->id,
            'quantidade' => 1,
            'valor_unitario' => $impressora->valor,
        ]);

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Pedido criado com sucesso!');
    }
}
