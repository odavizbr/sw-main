@extends('layouts.app')

@section('content')

<style>
    /* === GLOBAL DARK AZULADO (padrão usado nas páginas) === */
    html, body {
        background-color: #0f172a !important; /* fundo profundo azulado */
        color: #e6eef8 !important;
    }

    /* Força containers, rows e cols a seguirem o tema */
    .container,
    .row,
    .col,
    .card,
    .card-body,
    .bg-white,
    .bg-light,
    .section,
    header,
    main {
        background-color: transparent !important;
        color: #e6eef8 !important;
    }

    /* Cartão/hero principal */
    .hero-section {
        background: linear-gradient(180deg, #0f1b33 0%, #07111f 100%) !important;
        color: #e6eef8 !important;
        padding: 6rem 1.25rem;
        border-radius: 1rem;
        margin-bottom: 2.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(2,6,23,0.7);
    }

    /* Títulos */
    .hero-section h1, .hero-section .display-4 {
        color: #cfe8ff !important;
        font-weight: 800;
        font-size: 3rem;
        line-height: 1.05;
        text-shadow: 0 6px 20px rgba(13,110,253,0.12), 0 2px 8px rgba(0,0,0,0.6);
    }

    .hero-section p.lead {
        color: #c9d8ea !important;
        font-size: 1.15rem;
        margin-bottom: 1.5rem;
    }

    /* Botão principal azul/violeta alinhado ao padrão */
    .hero-section .btn-primary {
        background: linear-gradient(90deg, #0d6efd 0%, #4f46e5 100%) !important;
        border: none !important;
        color: #fff !important;
        font-weight: 700;
        padding: 0.9rem 1.8rem !important;
        border-radius: 0.75rem;
        box-shadow: 0 10px 30px rgba(13,110,253,0.18);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .hero-section .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 40px rgba(79,70,229,0.18);
    }

    /* Imagem hero */
    .hero-img {
        width: 100%;
        border-radius: 0.75rem;
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.05));
        box-shadow: 0 10px 40px rgba(2,6,23,0.7);
        object-fit: cover;
    }

    /* Neon/título secundário */
    .neon-title {
        color: #9ecbff !important;
        text-shadow:
            0 0 6px rgba(13,110,253,0.85),
            0 0 14px rgba(79,70,229,0.45);
    }

    /* Remove faixas cinza indesejadas herdadas do bootstrap */
    section,
    .container-fluid,
    .bg-light,
    .bg-body,
    .bg-body-tertiary,
    .bg-secondary,
    .row {
        background: transparent !important;
    }

    /* Responsividade: ajuste fontes e paddings */
    @media (max-width: 991px) {
        .hero-section {
            padding: 3.5rem 1rem;
        }
        .hero-section h1 {
            font-size: 2.2rem;
        }
        .hero-section p.lead {
            font-size: 1rem;
        }
    }

    /* Acessibilidade: links e ícones */
    a, .btn, .lead, .display-4 {
        color: inherit !important;
    }

    /* Garantia: sobrescrever classes brancas do bootstrap cards */
    .card, .card-body, .bg-white {
        background-color: transparent !important;
        color: #e6eef8 !important;
    }
</style>

{{-- Hero Section: espaçamento ampliado --}}
<div class="container py-5">
    <div class="hero-section mx-auto col-xxl-10 px-5 py-5" style="padding-top: 7rem !important; padding-bottom: 7rem !important;">
        <div class="row align-items-center g-5" style="row-gap: 4rem !important;">
            
            <div class="col-12 col-lg-6 order-2 order-lg-1" style="padding-top: 2rem !important; padding-bottom: 2rem !important;">
                <h1 class="display-4 fw-bold neon-title mb-4" style="margin-bottom: 2.5rem !important;">
                    Encontre a Impressora Ideal
                </h1>

                <p class="lead mb-5" style="font-size: 1.3rem; margin-bottom: 3rem !important;">
                    Tecnologia de ponta para escritório, casa ou produção profissional.
                </p>

                <div class="d-flex gap-4" style="margin-top: 1.5rem !important;">
                    <a href="{{ Auth::check() ? route('impressoras.index') : route('login') }}"
                       class="btn btn-primary btn-lg px-5 py-3 fw-bold">
                        Ver Todas as Impressoras
                    </a>
                </div>
            </div>

            <div class="col-12 col-lg-6 order-1 order-lg-2 text-center" style="padding-top: 2rem !important; padding-bottom: 2rem !important;">
                <img src="https://executiva.net/wp-content/uploads/2018/01/Executiva-Impressora-Multifuncional.jpg"
                     alt="Impressoras modernas"
                     class="hero-img mx-auto"
                     width="750"
                     height="550"
                     loading="lazy"
                     style="margin-top: 1rem !important; margin-bottom: 1rem !important;">
            </div>

        </div>
    </div>
</div>


@endsection
