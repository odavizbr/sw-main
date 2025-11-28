@extends('layouts.app')

@section('content')

<style>
    body {
        background: #0d0d0d !important;
        color: #f1f1f1;
    }

    .edit-container {
        background: #141414;
        padding: 25px;
        border-radius: 14px;
        border: 1px solid #1f1f1f;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        max-width: 650px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #e2e2e2;
    }

    input, select {
        background: #1b1b1b !important;
        color: #f1f1f1 !important;
        border: 1px solid #333 !important;
    }

    input:focus, select:focus {
        border-color: #0a84ff !important;
        box-shadow: 0 0 8px rgba(10,132,255,0.4);
    }

    .btn-save {
        background: #0a84ff;
        border: none;
        padding: 10px 20px;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-save:hover {
        background: #006fe6;
        box-shadow: 0 0 12px rgba(10,132,255,0.4);
        transform: scale(1.04);
    }

    .btn-back {
        color: #bbb;
        transition: .2s;
    }

    .btn-back:hover {
        color: white;
    }
</style>

<div class="container py-5 d-flex justify-content-center">
    <div class="edit-container">

        <h2 class="mb-4 text-center fw-bold">Editar Impressora</h2>

        <form action="{{ route('impressoras.update', $impressora->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Marca --}}
            <div class="mb-3">
                <label for="marca">Marca</label>
                <input type="text" id="marca" name="marca" class="form-control"
                       value="{{ $impressora->marca }}" required>
            </div>

            {{-- Tipo --}}
            <div class="mb-3">
                <label for="tipo">Tipo</label>
                <select id="tipo" name="tipo" class="form-select" required>
                    <option value="Laser" {{ $impressora->tipo == 'Laser' ? 'selected' : '' }}>Laser</option>
                    <option value="Jato de Tinta" {{ $impressora->tipo == 'Jato de Tinta' ? 'selected' : '' }}>Jato de Tinta</option>
                    <option value="Térmica" {{ $impressora->tipo == 'Térmica' ? 'selected' : '' }}>Térmica</option>
                </select>
            </div>

            {{-- Multifuncional --}}
            <div class="mb-3">
                <label for="multi">Multifuncional</label>
                <select id="multi" name="multi" class="form-select" required>
                    <option value="1" {{ $impressora->multi ? 'selected' : '' }}>Sim</option>
                    <option value="0" {{ !$impressora->multi ? 'selected' : '' }}>Não</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Preço (R$)</label>
                <input type="text" name="price" id="price" class="form-control"
                    value="{{ old('price', number_format($impressora->price, 2, ',', '.')) }}" required>
                @error('price')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>


            {{-- Foto --}}
            <div class="mb-3">
                <label for="foto">Foto (opcional)</label>
                <input type="file" id="foto" name="foto" class="form-control">
            </div>

            {{-- Botões --}}
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('impressoras.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Cancelar
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle"></i> Salvar Alterações
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
