@extends('layouts.app')

@section('content')

<style>
    /* --- Hero Section Dark Modern --- */
    .hero-section {
        background: linear-gradient(120deg, #1f1f1f 0%, #2c2c2c 100%);
        color: #f0f0f0;
        padding: 8rem 0;
        border-radius: 1rem;
        margin-bottom: 4rem;
        position: relative;
        overflow: hidden;
    }
    .hero-section h1 {
        font-weight: 800;
        font-size: 3rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
    }
    .hero-section p {
        font-size: 1.3rem;
        color: #d0d0d0;
        margin-bottom: 2rem;
    }
    .hero-section .btn-primary {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
        font-weight: bold;
        padding: 0.8rem 2rem;
        box-shadow: 0 0.5rem 1rem rgba(13,110,253,0.5);
    }
    .hero-section .btn-primary:hover {
        background: linear-gradient(90deg, #6610f2, #0d6efd);
    }

    .hero-img {
        border-radius: 1rem;
        box-shadow: 0 0 2rem rgba(0,0,0,0.7);
    }

    /* --- Cards Impressoras --- */
    .card-hover {
        background-color: #1c1c1c;
        border: none;
        border-radius: 1rem;
        color: #f0f0f0;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }
    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 0 2rem rgba(13,110,253,0.5);
    }
    .card-img-top.fixed-img {
        height: 220px;
        object-fit: contain;
        width: 100%;
        background-color: #2a2a2a;
        padding: 1rem;
    }
    .card-title-link {
        color: #fff;
        font-weight: 700;
        font-size: 1.25rem;
        text-decoration: none;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
    }
    .card-title-link:hover {
        color: #0d6efd;
    }
    .card-text {
        color: #b0b0b0;
        font-size: 0.95rem;
    }
    .impressora-price {
        color: #28a745;
        font-weight: bold;
        font-size: 1.15rem;
    }

    /* --- Section Background --- */
    .section-dark {
        background-color: #121212;
        padding: 5rem 0;
        border-radius: 1rem;
    }

    /* --- Neon Accent on Titles --- */
    .neon-title {
        color: #0d6efd;
        text-shadow:
            0 0 5px #0d6efd,
            0 0 10px #0d6efd,
            0 0 20px #6610f2,
            0 0 30px #6610f2;
    }

    /* Responsividade Hero */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2.2rem;
        }
        .hero-section p {
            font-size: 1rem;
        }
    }
</style>

{{-- Hero Section --}}
<div class="hero-section text-center container col-xxl-8 px-4 py-5">
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        <div class="col-10 col-sm-8 col-lg-6">
            <img src="https://executiva.net/wp-content/uploads/2018/01/Executiva-Impressora-Multifuncional.jpg" 
                 class="d-block mx-lg-auto img-fluid hero-img" 
                 alt="Impressoras modernas" 
                 width="700" height="500" loading="lazy">
        </div>
        <div class="col-lg-6 text-start">
            <h1 class="display-4 fw-bold neon-title">Encontre a Impressora Ideal</h1>
            <p class="lead">Tecnologia de ponta para escritório, casa ou produção profissional.</p>
            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                <a href="{{ Auth::check() ? route('impressoras.index') : route('login') }}" class="btn btn-primary btn-lg px-4 fw-bold">
                    Ver Todas as Impressoras
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Impressoras em Destaque --}}
<div class="section-dark">
    <div class="container py-4" style="max-width: 1200px;">
        <h2 class="text-center fw-bold mb-5 neon-title">Nossas Impressoras</h2>

        @if(isset($impressoras) && $impressoras->count() > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($impressoras as $impressora)
                    <div class="col">
                        <div class="card-hover h-100 shadow-sm">
                            <a href="{{ route('impressoras.show', $impressora->id) }}">
                                @if($impressora->image)
                                    <img src="{{ asset('storage/' . $impressora->image) }}" class="card-img-top fixed-img" alt="{{ $impressora->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x220?text=Sem+Imagem" class="card-img-top fixed-img" alt="Sem imagem">
                                @endif
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="{{ route('impressoras.show', $impressora->id) }}" class="card-title-link">
                                        {{ $impressora->name }}
                                    </a>
                                </h5>
                                <p class="card-text small text-truncate-lines">
                                    {{ $impressora->description }}
                                </p>
                                <div class="mt-auto">
                                    <span class="impressora-price">
                                        R$ {{ number_format($impressora->price, 2, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="col-12">
                <p class="text-center text-muted">Nenhuma impressora em destaque no momento.</p>
            </div>
        @endif
    </div>
</div>

@endsection
