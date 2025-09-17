@extends('layouts.app')
@section('title', 'Produtos')
@section('content')

    @php
    $breadcrumb = [
        'icon' => 'people-fill',
        'breadcrumbs' => [
            ['title' => 'Produtos', 'url' => route('produtos.index')],
            ['title' => 'Cadastrar', 'url' => route('produtos.create')]
        ]
    ];

    @endphp

    @include('components.breadcrumb', ['breadcrumbs' => $breadcrumb])

    <div>
        <div class="bg-white m-4 px-4 py-4 card">
            @include('components.notification')
            <form id="produto_formulario" method="post" action="{{route('produtos.store')}}">
                @csrf
                @method('post')
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="nome"><b>Nome</b><span style="color: red"> *</span></label>
                        <input class="form-control" name="nome" maxlength="150" type="text" placeholder="" value="{{old('nome')}}" required>
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="descricao"><b>Descrição</b><span style="color: red"> *</span></label>
                        <input value="{{old('descricao')}}" id="descricao" class="form-control" name="descricao" maxlength="150" type="text" placeholder="" required>
                    </div>
                </div>
                <div id="filtro" class="row">
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="preco" ><b>Preço</b><span style="color: red"> *</span></label>
                        <input id="preco" value="{{old('preco')}}" class="form-control" name="preco" maxlength="150" placeholder="" >
                    </div>
                    <div class="col-lg-4 col-md-4">
                        <label class="form-label" for="quantidade_estoque"><b>Quantidade em Estoque</b><span style="color: red"> *</span> </label>
                        <input value="{{old('quantidade_estoque')}}" class="form-control" name="quantidade_estoque" id="quantidade_estoque" type="number" min="0" step="1" required>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="col-2 btn btn-semas bi bi-floppy"> Salvar</button>
                    <a href="{{route('produtos.index')}}" id="button_clear" class="col-2 btn btn-outline-secondary bi bi-x-circle"> Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <style>
        .disabled-select {
            pointer-events: none;
            background-color: #e9ecef;
        }
    </style>

    <script>
        $(document).ready(function(){
            // Máscara para preço
            var precoMask = IMask(document.getElementById('preco'), {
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

            // Validação para quantidade de estoque
            $('#quantidade_estoque').on('keydown', function(e) {
                if (e.key === 'Backspace' || e.key === 'Delete' || e.key === 'Tab' || 
                    e.key === 'ArrowLeft' || e.key === 'ArrowRight' || e.key === 'ArrowUp' || e.key === 'ArrowDown' ||
                    e.ctrlKey || e.metaKey) {
                    return;
                }
                
                if (!/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });
            
            // Validação para quantidade
            $('#quantidade_estoque').on('input', function() {
                let value = parseInt($(this).val());
                
                if (value < 0) {
                    $(this).val(0);
                }
            });

            // Limpar formatação do preço antes de enviar
            $('form').on('submit', function(e) {
                const precoFormatado = precoMask.unmaskedValue;
                const precoNumerico = precoFormatado.replace('.', '').replace(',', '.');
                
                $('#preco').val(precoNumerico);
                
                const value = parseInt($('#quantidade_estoque').val());
                
                if (value < 0) {
                    e.preventDefault();
                    alert('A quantidade em estoque deve ser um número positivo ou zero.');
                    $('#quantidade_estoque').focus();
                }
            });
        });
    </script>
@endsection
