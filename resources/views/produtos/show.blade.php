@extends('layouts.app')
@section('title', 'Produtos')
@section('content')

    @php
    $breadcrumb = [
        'icon' => 'people-fill',
        'breadcrumbs' => [
            ['title' => 'Produtos', 'url' => route('produtos.index')],
            ['title' => 'Detalhes', 'url' => route('produtos.show', $produtos)]
        ]
    ];

    @endphp

    @include('components.breadcrumb', ['breadcrumbs' => $breadcrumb])

    <div>
        <div class="bg-white m-4 px-4 py-4 card">
            @include('components.notification')
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-4 col-md-4">
                            <label class="form-label" for="nome"><b>Nome</b></label><br>
                             <label class="form-label" for="nome">{{$produtos->nome}}</label>
                        </div>
                        <div class="col-lg-6 col-md-4">
                            <label class="form-label" for="descricao"><b>Descrição</b></label><br>
                            <label class="form-label" for="descricao">{{$produtos->descricao ?: 'Sem descrição'}}</label>
                        </div>
                    </div>
                    <div id="filtro" class="row">
                        <div class="col-lg-4 col-md-3">
                            <label class="form-label" for="preco"><b>Preço</b></label><br>
                            <label class="form-label" for="preco">R$ {{ number_format($produtos->preco, 2, ',', '.') }}</label>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <label class="form-label" for="quantidade_estoque"><b>Quantidade em Estoque</b></label><br>
                            <label class="form-label" for="quantidade_estoque">{{$produtos->quantidade_estoque}}</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="mt-4">
                    <a class="col-2 btn btn-semas" href="{{ route('produtos.edit', $produtos) }}" title="Editar">
                        <i class="bi bi-pencil-fill"></i> Editar
                    </a>
                    @php
                        $deleteModalArr = json_encode([
                            'id' => $produtos->id,
                            'message' => 'Deseja mesmo excluir o produto ' . $produtos->nome . ' ?',
                                'route' => route('produtos.destroy', $produtos)
                        ]);
                    @endphp
                    <label onclick='modalDelete({{$deleteModalArr}})' class="col-2 btn btn-danger"><span><i class="bi bi-trash-fill"></i>Excluir</span></label>

                    @include('components.modal-delete')

                    <a href="{{ url()->previous() }}" id="button_clear" class="col-2 btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i> Voltar</a>

                    @if (url()->previous() != route('produtos.index'))
                        <a href="{{ route('produtos.index') }}" id="button_clear" class="col-2 btn btn-outline-secondary bi bi-house-door-fill"> Retornar a Página Inicial</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
