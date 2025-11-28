@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4"><i class="bi bi-receipt me-2"></i>Meus Pedidos</h1>

    {{-- Verifica se há pedidos --}}
    @if ($orders->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="bi bi-journal-x" style="font-size: 4rem; color: var(--bs-gray-500);"></i>
                <h3 class="mt-4">Você ainda não fez nenhum pedido.</h3>

                {{-- 🔥 Agora fala sobre impressoras --}}
                <p class="text-muted">Explore nossas impressoras e faça sua primeira compra!</p>

                {{-- 🔥 Botão corrigido para impressoras.index --}}
                <a href="{{ route('impressoras.index') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-shop me-1"></i> Ver Impressoras
                </a>
            </div>
        </div>
    @else

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4">ID do Pedido</th>
                                <th class="py-3 px-4">Data</th>
                                <th class="py-3 px-4 text-end">Total</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="py-3 px-4 fw-medium">#{{ $order->id }}</td>
                                    <td class="py-3 px-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-3 px-4 text-end">
                                        R$ {{ number_format($order->total, 2, ',', '.') }}
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        @php
                                            $statusClass = 'bg-secondary';
                                            if (in_array(strtolower($order->status), ['pago', 'concluído', 'entregue'])) {
                                                $statusClass = 'bg-success';
                                            } elseif (in_array(strtolower($order->status), ['pendente', 'processando'])) {
                                                $statusClass = 'bg-warning text-dark';
                                            } elseif (strtolower($order->status) == 'cancelado') {
                                                $statusClass = 'bg-danger';
                                            }
                                        @endphp

                                        <span class="badge rounded-pill {{ $statusClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td class="py-3 px-4 text-end">
                                        {{-- 🔥 Mantém o botão de detalhes --}}
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Ver Detalhes">
                                            <i class="bi bi-eye-fill"></i> Detalhes
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    @endif
</div>
@endsection
