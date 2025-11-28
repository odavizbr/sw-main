@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 850px;">

    <div class="card shadow-lg border-0 bg-dark text-light rounded-4 animate__animated animate__fadeIn">

        <div class="card-header bg-black border-bottom border-secondary py-3 rounded-top-4">
            <h1 class="h4 mb-0 text-center text-light">
                <i class="bi bi-printer me-2"></i>
                Detalhes da Impressora
            </h1>
        </div>

        <div class="card-body p-4 p-md-5">

            {{-- FOTO DA IMPRESSORA --}}
            <div class="text-center mb-4">
                @if ($impressora->foto)
                    <img src="{{ asset('storage/' . $impressora->foto) }}"
                         class="img-fluid rounded shadow-sm animate__animated animate__zoomIn"
                         style="max-height: 260px;">
                @else
                    <img class="img-fluid rounded shadow-sm"
                         style="max-height: 260px;"
                         src="https://via.placeholder.com/600x400?text=Sem+Imagem"
                         alt="Sem imagem">
                @endif
            </div>

            {{-- TÍTULO --}}
            <h1 class="display-6 fw-bold text-center mb-4">
                {{ $impressora->marca }} - {{ $impressora->modelo ?? 'Modelo não informado' }}
            </h1>

            {{-- VALOR --}}
            @if($impressora->valor)
            <h2 class="display-5 text-success fw-bold text-center mb-4">
                R$ {{ number_format($impressora->valor, 2, ',', '.') }}
            </h2>
            @endif

            {{-- DADOS EM LISTA --}}
            <ul class="list-group bg-dark border-0 mb-4">

                <li class="list-group-item bg-dark text-light border-secondary py-3">
                    <strong><i class="bi bi-upc-scan me-2"></i>Marca:</strong>
                    <span class="float-end">{{ $impressora->marca }}</span>
                </li>

                <li class="list-group-item bg-dark text-light border-secondary py-3">
                    <strong><i class="bi bi-type me-2"></i>Tipo:</strong>
                    <span class="float-end">{{ $impressora->tipo }}</span>
                </li>

                <li class="list-group-item bg-dark text-light border-secondary py-3">
                    <strong><i class="bi bi-ui-checks me-2"></i>Multifuncional:</strong>
                    <span class="float-end">
                        @if ($impressora->multi)
                            <span class="badge bg-success">Sim</span>
                        @else
                            <span class="badge bg-danger">Não</span>
                        @endif
                    </span>
                </li>

                <li class="list-group-item bg-dark text-light border-secondary py-3">
                    <strong><i class="bi bi-calendar-event me-2"></i>Data de Cadastro:</strong>
                    <span class="float-end">
                        {{ \Carbon\Carbon::parse($impressora->datacad)->format('d/m/Y H:i') }}
                    </span>
                </li>

            </ul>

            {{-- BOTÕES DE AÇÃO --}}
            <div class="row g-3 mt-4">

                {{-- BOTÃO FAVORITAR --}}
                <div class="col-md-4">
                    <form action="{{ route('favorites.toggle', $impressora->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-warning w-100 py-2 rounded-3">

                            @auth
                                @if(in_array($impressora->id, $userFavorites))
                                    <i class="bi bi-star-fill me-1"></i> Remover dos Favoritos
                                @else
                                    <i class="bi bi-star me-1"></i> Favoritar
                                @endif
                            @else
                                <i class="bi bi-star me-1"></i> Favoritar
                            @endauth
                        </button>
                    </form>
                </div>

                {{-- ADICIONAR AO CARRINHO --}}
                <div class="col-md-4">
                    <form action="{{ route('cart.add', $impressora->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-primary w-100 py-2 rounded-3">
                            <i class="bi bi-cart-plus me-1"></i> Adicionar ao Carrinho
                        </button>
                    </form>
                </div>

                {{-- COMPRAR AGORA --}}
                <div class="col-md-4">
                    <form action="{{ route('orders.fast', $impressora->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success w-100 py-2 rounded-3">
                            <i class="bi bi-bag-check me-1"></i> Comprar Agora
                        </button>
                    </form>
                </div>
            </div>

            {{-- BOTÕES CRUD (somente admin) --}}
            @auth
                @if(auth()->user()->is_admin)
                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('impressoras.index') }}" 
                       class="btn btn-outline-light px-4 py-2 rounded-3">
                        <i class="bi bi-arrow-left me-1"></i>
                        Voltar
                    </a>

                    <a href="{{ route('impressoras.edit', $impressora->id) }}" 
                       class="btn btn-primary px-4 py-2 rounded-3">
                        <i class="bi bi-pencil-square me-1"></i>
                        Editar
                    </a>

                    <form action="{{ route('impressoras.destroy', $impressora->id) }}" 
                          method="POST"
                          onsubmit="return confirm('Tem certeza que deseja excluir esta impressora?')">

                        @csrf @method('DELETE')

                        <button type="submit" 
                                class="btn btn-danger px-4 py-2 rounded-3">
                            <i class="bi bi-trash me-1"></i>
                            Excluir
                        </button>
                    </form>

                </div>
                @endif
            @endauth

        </div>
    </div>

</div>
@endsection
