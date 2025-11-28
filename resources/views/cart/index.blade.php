@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Carrinho</h1>

    @php
        $cart = session('cart', []);
    @endphp

    @if(count($cart) === 0)
        <p>Seu carrinho está vazio.</p>
    @else

        <table class="table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Marca</th>
                    <th>Tipo</th>
                    <th>Preço</th>
                    <th>Qtd.</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($cart as $item)
                    <tr>
                        <td>
                            @if ($item['foto'])
                                <img src="{{ asset('storage/' . $item['foto']) }}" width="70">
                            @endif
                        </td>

                        <td>{{ $item['marca'] }}</td>
                        <td>{{ $item['tipo'] }}</td>
                        <td>R$ {{ number_format($item['price'], 2, ',', '.') }}</td>
                        <td>{{ $item['quantity'] }}</td>

                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @endif

</div>
@endsection
