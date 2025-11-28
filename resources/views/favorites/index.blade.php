@extends('layouts.app')

@section('content')

{{-- CSS dos cards --}}
<style>
    .card-img-top.fixed-img { height: 220px; object-fit: cover; width: 100%; }
    .card-hover { transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; }
    .card-hover:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important; }
    .text-truncate-lines { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; min-height: 40px; }
    .card-title-link { text-decoration: none; color: inherit; }
    .card-title-link:hover { color: var(--bs-primary); }
</style>

<div class="container py-4" style="max-width: 1200px;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
        <h1>Minhas Impressoras Favoritas</h1>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
       @forelse($impressoras as $imp)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm card-hover position-relative">

                    {{-- Botão de Favorito --}}
                    <form action="{{ route('favorites.toggle', $imp->id) }}" method="POST" 
                          class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm like-btn">
                            <i class="bi bi-heart-fill"></i>
                        </button>
                    </form>

                    <a href="{{ route('impressoras.show', $imp->id) }}">
                        @if($imp->foto)
                            <img src="{{ asset('storage/' . $imp->foto) }}" 
                                 class="card-img-top fixed-img" 
                                 alt="{{ $imp->nome }}">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=Sem+Imagem" 
                                 class="card-img-top fixed-img" alt="Sem imagem">
                        @endif
                    </a>

                    <div class="card-body d-flex flex-column pb-0">
                        <h5 class="card-title">
                            <a href="{{ route('impressoras.show', $imp->id) }}" class="card-title-link">
                                {{ $imp->nome }}
                            </a>
                        </h5>

                        <p class="card-text text-muted small text-truncate-lines">
                            {{ $imp->descricao ?? 'Sem descrição disponível.' }}
                        </p>

                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h5 mb-0 fw-bold text-success">
                                    R$ {{ number_format($imp->preco, 2, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-center bg-transparent border-top-0 pt-0">
                        <a href="{{ route('impressoras.show', $imp->id) }}" class="btn btn-outline-primary btn-sm">
                            Ver Detalhes
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4 class="alert-heading">Sua lista de impressoras favoritas está vazia.</h4>
                    <p>Clique no coração <i class="bi bi-heart"></i> nas impressoras para adicioná-las aqui.</p>
                    <hr>
                    <a href="{{ route('impressoras.index') }}" class="btn btn-primary">Ver impressoras</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $impressoras->links() }}
    </div>

</div>
@endsection
