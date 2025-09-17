<?php

namespace App\Http\Controllers;

use App\Services\ProdutoService;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ProdutoController extends Controller
{
    protected $produtoService;

    public function __construct(ProdutoService $produtoService)
    {
        $this->produtoService = $produtoService;
    }

    public function index(Request $request): View
    {
        $produtos = $this->produtoService->getAllProducts();
        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        try {
            $produto = $this->produtoService->createProduct($request->all());
            return redirect()->route('produtos.show', $produto->id)
                ->with('success', 'Produto criado com sucesso!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao criar produto: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Produto $produtos)
    {
        return view('produtos.show', compact('produtos'));
    }

    public function edit(Produto $produtos)
    {
        return view('produtos.edit', compact('produtos'));
    }

    public function update(Request $request, Produto $produtos)
    {
        try {
            $this->produtoService->updateProduct($produtos->id, $request->all());
            return redirect()->route('produtos.show', $produtos)
                ->with('success', 'Produto atualizado com sucesso!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao atualizar produto: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Produto $produtos)
    {
        try {
            $this->produtoService->deleteProduct($produtos->id);
            return redirect()->route('produtos.index')
                ->with('success', 'Produto excluído com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao excluir produto: ' . $e->getMessage());
        }
    }

    public function getProductsDataTable(Request $request)
    {
        // $this->saveFilter('produtos', $request->all());

        $filters = $request->only(['nome', 'descricao', 'preco_min', 'preco_max', 'estoque_min']);
        $produtos = $this->produtoService->getProdutosDataTable($filters);

        return DataTables::of($produtos)
        ->addColumn('acao', function ($produto) {
            $deleteModalArr = json_encode([
                'id' => $produto->id,
                'message' => 'Deseja mesmo excluir o produto ' . $produto->nome . '?',
                'route' => route('produtos.destroy', $produto->id)
            ]);

            $actions = "<div style='white-space: nowrap;'>"
                    . "     <a class='btn btn-opaque-semas me-2' href='"
                    .       route('produtos.show', $produto->id)
                    . "     '><span><i class='bi bi-eye-fill'></i></span></a>"

                    . "     <a class='btn btn-opaque-semas me-2' href='"
                    .       route('produtos.edit', $produto->id)
                    . "     ' style='position: relative'> <span><i class='bi bi-pencil-fill' ></i></span></a>"

                    . "     <label onclick='modalDelete({$deleteModalArr})' class='btn btn-opaque-semas-danger me-1'>"
                    . "            <span><i class='bi bi-trash-fill'></i></span>"
                    . "     </label>"

                    . " </div>";

            return $actions;
        })
        ->rawColumns(['acao'])
        ->make(true);
    }

}