@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 750px;">

    <div class="card shadow-lg border-0 bg-dark text-light rounded-4 animate__animated animate__fadeIn">
        
        <div class="card-header bg-black border-bottom border-secondary py-3 rounded-top-4">
            <h1 class="h4 mb-0 text-center text-light">Cadastrar Impressora</h1>
        </div>

        <div class="card-body p-4 p-md-5">

            {{-- ERROS --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('impressoras.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf

                {{-- MARCA --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Marca</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary text-white border-0">
                            <i class="bi bi-upc-scan"></i>
                        </span>
                        <input type="text" name="marca" class="form-control bg-dark text-light border-secondary @error('marca') is-invalid @enderror"
                               value="{{ old('marca') }}" required>
                        @error('marca')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- TIPO --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary text-white border-0">
                            <i class="bi bi-printer"></i>
                        </span>
                        <input type="text" name="tipo" class="form-control bg-dark text-light border-secondary @error('tipo') is-invalid @enderror"
                               value="{{ old('tipo') }}" required>
                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- MULTIFUNCIONAL --}}
<div class="mb-3">
    <label class="form-label fw-semibold d-flex align-items-center gap-2">
        <i class="bi bi-ui-checks text-white"></i> Multifuncional
    </label>

    {{-- ENVIA false quando o checkbox estiver DESMARCADO --}}
    <input type="hidden" name="multi" value="0">

    <div class="form-check form-switch">
        <input 
            class="form-check-input bg-success border-success"
            type="checkbox"
            role="switch"
            name="multi"
            value="1"
            {{ old('multi') == 1 ? 'checked' : '' }}>
    </div>
</div>


                {{-- DATA CADASTRO --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Data de Cadastro</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary text-white border-0">
                            <i class="bi bi-calendar-event"></i>
                        </span>
                        <input type="datetime-local" name="datacad" class="form-control bg-dark text-light border-secondary @error('datacad') is-invalid @enderror"
                               value="{{ old('datacad', now()->format('Y-m-d\TH:i')) }}" required>
                        @error('datacad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Preço (R$)</label>
                    <input type="text" name="price" id="price" class="form-control"
                        value="{{ old('price') }}" placeholder="0,00" required>
                    @error('price')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>


                {{-- FOTO --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto</label>
                    <input type="file" name="foto" class="form-control bg-dark text-light border-secondary @error('foto') is-invalid @enderror" accept="image/*">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BOTÕES --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('impressoras.index') }}" class="btn btn-outline-light px-4 py-2 rounded-3">
                        <i class="bi bi-x-lg me-1"></i> Cancelar
                    </a>

                    <button type="submit" class="btn btn-success px-4 py-2 rounded-3 animate__animated animate__pulse animate__infinite">
                        <i class="bi bi-check-lg me-1"></i> Cadastrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')

        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
@endsection
