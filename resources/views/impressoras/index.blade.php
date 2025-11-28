@extends('layouts.app')

@section('content')

<style>
    /* ---------------------- GLOBAL DARK ---------------------- */
    body {
        background-color: #0b0e13 !important;
        color: #e2e6f0 !important;
    }

    h1, h5, strong, span, p {
        color: #e2e6f0 !important;
    }

    /* ---------------------- COMPONENTES ---------------------- */

    .page-wrapper {
        padding-top: 4rem;
        padding-bottom: 5rem;
    }

    /* Título */
    .page-title {
        font-size: 2.8rem;
        font-weight: 800;
        color: #8ab4ff !important;
        text-shadow: 0 0 12px rgba(138,180,255,0.45);
    }

    /* Botão "Cadastrar" */
    .btn-create {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
        padding: 12px 22px;
        border-radius: 10px;
        color: white !important;
        font-weight: 600;
        box-shadow: 0 0 14px rgba(13,110,253,0.25);
        transition: 0.25s;
    }
    .btn-create:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(13,110,253,0.45);
    }

    /* Cards */
    .printer-card {
        background: #141820;
        border: 1px solid #1f2430;
        border-radius: 14px;
        transition: 0.25s ease;
    }
    .printer-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.5);
        border-color: #2d3345;
    }

    /* Imagem */
    .printer-img {
        border-radius: 14px 14px 0 0;
        height: 240px;
        object-fit: cover;
    }

    /* Textos */
    .text-muted-dark {
        color: #a9b1c5 !important;
    }

    /* Botão Detalhes */
    .btn-details {
        background: #1b1f28;
        border: 1px solid #2a2f3d;
        color: #e5e9f5 !important;
        border-radius: 8px;
        transition: 0.25s ease;
    }
    .btn-details:hover {
        background: #141820;
        border-color: #4a5670;
        transform: scale(1.05);
    }

</style>

<div class="container page-wrapper">

    {{-- Título --}}
    <h1 class="mb-4 text-center page-title">Impressoras</h1>

    {{-- Botão criar --}}
    <div class="text-center mb-5">
        <a href="{{ route('impressoras.create') }}" class="btn-create">
            <i class="bi bi-plus-circle me-1"></i> Cadastrar Impressora
        </a>
    </div>

   {{-- LISTAGEM --}}
<div class="row g-4">
    @foreach($impressoras as $imp)
        <div class="col-md-4">
            <div class="printer-card">

                {{-- Imagem --}}
                <img src="{{ $imp->foto ? asset('storage/'.$imp->foto) : 'https://via.placeholder.com/300x240?text=Sem+Imagem' }}" 
                     class="printer-img w-100">

                <div class="p-3">

                    {{-- Marca e Tipo --}}
                    <h5 class="mb-1">
                        {{ $imp->marca }} 
                        <span class="text-muted-dark">({{ $imp->tipo }})</span>
                    </h5>

                    {{-- Multifuncional --}}
                    <p class="text-muted-dark mb-2">
                        Multifuncional: <strong>{{ $imp->multi ? 'Sim' : 'Não' }}</strong>
                    </p>

                    {{-- Botão Detalhes --}}
                    <a href="{{ route('impressoras.show', $imp->id) }}" class="btn btn-details w-100 py-2">
                        <i class="bi bi-search me-1"></i> Detalhes
                    </a>

                </div>
            </div>
        </div>
    @endforeach
</div>

</div>

@endsection
