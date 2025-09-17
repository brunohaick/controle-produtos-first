@extends('layouts.app')
@section('title', 'Produtos')
@section('content')

@php
    $breadcrumb = [
        'icon' => 'people-fill',
        'breadcrumbs' => [
            ['title' => 'Produtos', 'url' => route('produtos.index')]
        ]
    ];
@endphp

@include('components.breadcrumb', ['breadcrumbs' => $breadcrumb])

<div class="card border-0 accordion m-4" id="accordionFiltro">
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse" aria-expanded="true" aria-controls="collapse">
                <span><i class="bi bi-search me-2"></i></span>Pesquisar Produto
            </button>
        </h2>

        <div id="collapse" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionFiltro">
            <hr class="mx-3 my-0">
            <div class="accordion-body">
                <div class="row row-cos-6">
                    <div class="col-lg-3 col-md-4">
                        <b><label for="nome" class="form-label">Nome</label></b>
                        <input id="nome" name="nome" type="text" class="form-control" value="{{ isset(session('filters')['produtos']['nome']) ? session('filters')['produtos']['nome'] : "" }}">
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <b><label for="descricao" class="form-label">Descrição</label></b>
                        <input id="descricao" name="descricao" type="text" class="form-control" value="{{ isset(session('filters')['produtos']['descricao']) ? session('filters')['produtos']['descricao'] : "" }}">
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <b><label for="preco_min" class="form-label">Preço Mín.</label></b>
                        <input id="preco_min" name="preco_min" type="text" class="form-control" value="{{ isset(session('filters')['produtos']['preco_min']) ? session('filters')['produtos']['preco_min'] : "" }}">
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <b><label for="preco_max" class="form-label">Preço Max.</label></b>
                        <input id="preco_max" name="preco_max" type="text" class="form-control" value="{{ isset(session('filters')['produtos']['preco_max']) ? session('filters')['produtos']['preco_max'] : "" }}">
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <b><label for="estoque_min" class="form-label">Estoque Mín.</label></b>
                        <input id="estoque_min" name="estoque_min" type="text" class="form-control" value="{{ isset(session('filters')['produtos']['estoque_min']) ? session('filters')['produtos']['estoque_min'] : "" }}">
                    </div>
                    <div>
                        <button id="button_search" class="col-lg-2 btn btn-outline-semas mt-4"><i class="bi bi-search"></i> Filtrar</button>
                        <button id="button_clear" class="col-lg-2 btn btn-outline-semas mt-4"><i class="bi bi-eraser"></i> Limpar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 card-body m-4 px-6 py-6">
    <div>
        @include('components.notification')

    </div>
    <span>Relação de Produtos</span>
    <hr>
    <div>
        <a class="col-lg-2 btn btn-semas mb-2" href="{{route('produtos.create')}}" role="button"><i class="bi bi-plus-circle"></i> Novo Produto</a>
    </div>
    <div class="table-container">
        <table id="produtos_table" class="table table-hover">
            <thead>
                <tr>
                    <th scope="col" class="text-center">Nome</th>
                    <th scope="col" class="text-center">Descrição</th>
                    <th scope="col" class="text-center">Preço</th>
                    <th scope="col" class="text-center">Estoque</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
    @include('components.modal-delete')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.5.2/css/dataTables.dateTime.min.css">
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
<script src="https://cdn.datatables.net/datetime/1.5.2/js/dataTables.dateTime.min.js"></script>

<script src="https://cdn.datatables.net/buttons/3.0.2/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.dataTables.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.2/js/buttons.print.min.js"></script>

<script>
    var produtos_table = $('#produtos_table').DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        ajax: {
            url: '{{ route("produtos.data") }}',
            data: function(d) {
                d.nome = $('#nome').val();
                d.descricao = $('#descricao').val();
                d.preco_min = $('#preco_min').val();
                d.preco_max = $('#preco_max').val();
                d.estoque_min = $('#estoque_min').val();
            },
        },
        order: [
            [0, 'asc'],
        ],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/2.0.3/i18n/pt-BR.json',
        },
        columns: [
            { data: 'nome', name: 'nome' },
            { data: 'descricao', name: 'descricao' },
            { data: 'preco', name: 'preco' },
            { data: 'estoque', name: 'estoque', className: 'text-center' },
            { data: 'acao', className: 'text-center', orderable: false, searchable: false }
        ],
        layout: {
            topEnd: {
                pageLength: {
                    menu: [5, 10, 25, 50]
                },
            },
            topStart: false
        },
    });

    $(document).ready(function(){
        $('#button_search').on('click', function() {
            produtos_table.ajax.reload();
        });

        $(document).on("keydown", function(e){
            if(e.key === "Escape" || e.which === 13){
                produtos_table.ajax.reload();
            }
        });

        $('#button_clear').on('click', function() {
            $('#nome').val('');
            $('#descricao').val('');
            $('#preco_min').val('');
            $('#preco_max').val('');
            $('#estoque_min').val('');

            produtos_table.search('').columns().search('').draw();
        });

        // Máscara para preço mínimo
        var precoMinMask = IMask(document.getElementById('preco_min'), {
            mask: 'R$ num',
            blocks: {
                num: {
                    mask: Number,
                    scale: 2,
                    thousandsSeparator: '.',
                    padFractionalZeros: true,
                    normalizeZeros: true,
                    radix: ',',
                    mapToRadix: ['.']
                }
            }
        });

        // Máscara para preço máximo
        var precoMaxMask = IMask(document.getElementById('preco_max'), {
            mask: 'R$ num',
            blocks: {
                num: {
                    mask: Number,
                    scale: 2,
                    thousandsSeparator: '.',
                    padFractionalZeros: true,
                    normalizeZeros: true,
                    radix: ',',
                    mapToRadix: ['.']
                }
            }
        });

        var estoqueMinMask = IMask(document.getElementById('estoque_min'), {
            mask: 'num',
            blocks: {
                num: {
                    mask: Number,
                }
            }
        });

    });

    $('#nome').focus();
</script>

@endsection
