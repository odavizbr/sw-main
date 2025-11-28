@extends('layouts.app')

@section('content')

<style>
    /* --- ANIMAÇÕES E ESTILO GLOBAL --- */
    body {
        background: #0d0d0d !important;
        color: #f1f1f1;
    }

    .title-animate {
        animation: fadeDown 0.8s ease-out;
    }

    @keyframes fadeDown {
        from { opacity: 0; transform: translateY(-12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .btn-animate {
        animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* --- CARDS --- */
    .printer-card {
        background: #141414;
        border: 1px solid #1f1f1f;
        border-radius: 14px;
        transition: transform .25s ease, box-shadow .25s ease;
        box-shadow: 0 0 0 rgba(255,255,255,0);
    }

    .printer-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border-color: #2b2b2b;
    }

    .printer-img {
        border-radius: 14px 14px 0 0;
        height: 220px;
        object-fit: cover;
    }

    /* --- TITULOS E TEXTOS --- */
    .text-muted-dark {
        color: #bbb !important;
    }

    /* --- BOTÃO DETALHES --- */
    .btn-details {
        background: #222;
        border: 1px solid #323232;
        color: #e6e6e6;
        transition: all .25s ease;
    }

    .btn-details:hover {
        background: #111;
        border-color: #555;
        transform: scale(1.05);
    }

    /* --- BOTÃO CADASTRAR --- */
    .btn-create {
        background: #0a84ff;
        border: none;
        color: white;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: 8px;
        transition: all .25s ease;
    }

    .btn-create:hover {
        background: #006fe6;
        transform: scale(1.04);
        box-shadow: 0 0 12px rgba(10,132,255,0.45);
    }

</style>

<div class="container mt-4">

    {{-- TÍTULO --}}
    <h1 class="mb-4 text-center title-animate">Impressoras</h1>

    {{-- BOTÃO CADASTRAR --}}
    <div class="text-center mb-4 btn-animate">
        <a href="{{ route('impressoras.create') }}" class="btn-create">
            <i class="bi bi-plus-circle me-1"></i> Cadastrar Impressora
        </a>
    </div>

    {{-- LISTAGEM --}}
    <div class="row">
        @foreach($impressoras as $imp)
            <div class="col-md-4 mb-4">
                <div class="printer-card">

                    {{-- IMAGEM --}}
                    @if($imp->foto)
                        <img src="{{ asset('storage/'.$imp->foto) }}" class="printer-img w-100">
                    @else
                        <img src="https://via.placeholder.com/300x220?text=Sem+Imagem" class="printer-img w-100">
                    @endif

                    <div class="p-3">

                        <h5 class="mb-1">{{ $imp->marca }} <span class="text-muted-dark">({{ $imp->tipo }})</span></h5>

                        <p class="text-muted-dark mb-2">
                            Multifuncional: <strong>{{ $imp->multi ? 'Sim' : 'Não' }}</strong>
                        </p>

                        {{-- BOTÃO DETALHES --}}
                        <a href="{{ route('impressoras.show', $imp->id) }}" class="btn btn-details w-100">
                            <i class="bi bi-search me-1"></i> Detalhes
                        </a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
