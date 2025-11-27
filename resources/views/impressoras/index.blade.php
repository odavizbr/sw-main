@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Impressoras</h1>

    <a href="{{ route('impressoras.create') }}" class="btn btn-primary mb-3">Cadastrar Impressora</a>

    <div class="row">
        @foreach($impressoras as $imp)
            <div class="col-md-4">
                <div class="card mb-3">
                    @if($imp->foto)
                        <img src="{{ asset('storage/'.$imp->foto) }}" class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5>{{ $imp->marca }} ({{ $imp->tipo }})</h5>
                        <p>
                            Multifuncional:
                            {{ $imp->multifuncional ? 'Sim' : 'Não' }}
                        </p>
                        <a href="{{ route('impressoras.show', $imp->id) }}" class="btn btn-secondary">
                            Detalhes
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
