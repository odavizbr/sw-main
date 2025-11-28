@extends('layouts.app')

@section('content')

<div class="container py-5">

    {{-- Título e botão Continuar Comprando --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-white">
            <i class="bi bi-cart3 me-2"></i> Meu Carrinho
        </h1>

        {{-- 🔥 AGORA APONTA PARA IMPRESSORAS --}}
        <a href="{{ route('impressoras.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Continuar Comprando
        </a>
    </div>

    {{-- Mensagem de Erro --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Mensagem de Sucesso --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    @if(Cart::getContent()->count() > 0)

    <div class="row">

        {{-- LISTA DE ITENS --}}
        <div class="col-lg-8">
            @foreach(Cart::getContent() as $item)
            
            <div class="card mb-3 shadow-sm border-0 bg-dark text-light">
                <div class="row g-0">

                    {{-- FOTO --}}
                    <div class="col-md-2 d-flex align-items-center justify-content-center p-2">
                        @php
                            $imageUrl = isset($item->attributes['image']) && $item->attributes['image']
                                ? asset('storage/' . $item->attributes['image'])
                                : 'https://via.placeholder.com/100?text=Sem+Img';
                        @endphp

                        <img src="{{ $imageUrl }}"
                             class="img-fluid rounded"
                             alt="{{ $item->name }}"
                             style="max-height: 100px; object-fit: contain;">
                    </div>

                    {{-- DADOS --}}
                    <div class="col-md-10">
                        <div class="card-body">

                            <div class="d-flex justify-content-between">
                                <h5 class="card-title text-white">{{ $item->name }}</h5>

                                <span class="h5 fw-bold text-success">
                                    R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}
                                </span>
                            </div>

                            <p class="text-secondary">
                                Preço unitário: R$ {{ number_format($item->price, 2, ',', '.') }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">

                                {{-- ATUALIZAR --}}
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number" name="quantity"
                                           value="{{ $item->quantity }}" min="1"
                                           class="form-control form-control-sm bg-dark text-white border-secondary"
                                           style="width: 70px;">

                                    <button type="submit" class="btn btn-outline-info btn-sm ms-2">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>

                                {{-- REMOVER --}}
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash-fill"></i> Remover
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            @endforeach
        </div>

        {{-- RESUMO DO PEDIDO --}}
        <div class="col-lg-4">

            <div class="card shadow-sm border-0 bg-dark text-light sticky-top" style="top: 2rem;">

                <div class="card-body">
                    <h4 class="mb-4 text-white">Resumo do Pedido</h4>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                            <span>Subtotal ({{ Cart::getTotalQuantity() }} itens)</span>
                            <span>R$ {{ number_format(Cart::getSubTotal(), 2, ',', '.') }}</span>
                        </li>

                        <li class="list-group-item bg-dark text-light d-flex justify-content-between">
                            <span>Frete</span>
                            <span class="text-success">Grátis</span>
                        </li>

                        <li class="list-group-item bg-dark text-light d-flex justify-content-between fw-bold h5">
                            <span>Total</span>
                            <span>R$ {{ number_format(Cart::getTotal(), 2, ',', '.') }}</span>
                        </li>

                    </ul>

                    <div class="d-grid mt-4">
                        <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg">
                            Finalizar Compra
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>

    @else

    {{-- CARRINHO VAZIO --}}
    <div class="card border-0 shadow-sm text-center py-5 bg-dark text-light">
        <div class="card-body">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: gray;"></i>

            <h3 class="mt-4 text-white">Seu carrinho está vazio</h3>
            <p class="text-secondary">Você ainda não adicionou nenhuma impressora.</p>

            {{-- 🔥 AGORA APONTA PARA IMPRESSORAS --}}
            <a href="{{ route('impressoras.index') }}" class="btn btn-primary mt-3">
                <i class="bi bi-shop me-1"></i> Ver Impressoras
            </a>
        </div>
    </div>

    @endif

</div>

@endsection
