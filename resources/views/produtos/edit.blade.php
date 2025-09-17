@extends('layouts.app')
@section('title', 'Produtos')
@section('content')

    @php
    $breadcrumb = [
        'icon' => 'people-fill',
        'breadcrumbs' =>[
            ['title' => 'Produtos', 'url' => route('produtos.index')],
            ['title' => 'Editar', 'url' => route('produtos.edit', ['produtos' => $produtos->id])]
        ]
    ];
    @endphp

    @include('components.breadcrumb', ['breadcrumbs' => $breadcrumb])

    <div>
        <div class="card border-0 card-body m-4 px-6 py-6">
            @include('components.notification')

            <form method="post" action="{{route('produtos.update', ['produtos' => $produtos])}}">
                @csrf
                @method('put')
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <b><label class="form-label" for="nome">Nome<span style="color: red"> *</span></label></b>
                        <input class="form-control" name="nome" maxlength="250" type="text" placeholder="" value="{{ $produtos->nome }}" required>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <b><label class="form-label" for="tipo_documento">Descrição<span style="color: red"> *</span></label></b>
                        <input id="descricao" class="form-control" name="descricao" maxlength="150" type="text" placeholder="" value="{{ $produtos->descricao }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="preco" ><b>Preço</b><span style="color: red"> *</span></label>
                        <input id="preco" class="form-control" name="preco" maxlength="150" placeholder="" value="{{ $produtos->preco }}">
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="quantidade_estoque"><b>Quantidade em Estoque</b><span style="color: red"> *</span> </label>
                        <input class="form-control" name="quantidade_estoque" id="quantidade_estoque" type="number" min="0" step="1" required value="{{ $produtos->quantidade_estoque }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="col-2 btn btn-semas bi bi-floppy"> Salvar</button>
                    <a href="{{route('produtos.index')}}" id="button_clear" class="col-2 btn btn-outline-secondary bi bi-x-circle"> Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
