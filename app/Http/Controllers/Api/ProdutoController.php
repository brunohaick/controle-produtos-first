<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProdutoRequest;
use App\Http\Responses\ApiResponse;
use App\Services\ProdutoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdutoController extends Controller
{
    protected $produtoService;

    public function __construct(ProdutoService $produtoService)
    {
        $this->produtoService = $produtoService;
    }

    public function index(Request $request)
    {
        try {
            $search = $request->get('search');
            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');
            $minStock = $request->get('min_stock');
            $perPage = $request->get('per_page', 15);

            if ($search) {
                $produtos = $this->produtoService->searchProducts($search);
            } elseif ($minPrice && $maxPrice) {
                $produtos = $this->produtoService->filterProductsByPrice($minPrice, $maxPrice);
            } elseif ($minStock !== null) {
                $produtos = $this->produtoService->filterProductsByStock($minStock);
            } else {
                $produtos = $this->produtoService->getPaginatedProducts($perPage);
            }

            return ApiResponse::success($produtos, 'Produtos listados com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao listar produtos: ' . $e->getMessage());
        }
    }

    public function store(ProdutoRequest $request)
    {
        try {
            $produto = $this->produtoService->createProduct($request->validated());
            return ApiResponse::success($produto, 'Produto criado com sucesso', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao criar produto: ' . $e->getMessage());
        }
    }

    public function show(int $id)
    {
        try {
            $produto = $this->produtoService->getProductById($id);
            
            if (!$produto) {
                return ApiResponse::notFound('Produto não encontrado');
            }

            return ApiResponse::success($produto, 'Produto encontrado com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao buscar produto: ' . $e->getMessage());
        }
    }

    public function update(ProdutoRequest $request, int $id)
    {
        try {
            $produto = $this->produtoService->getProductById($id);
            
            if (!$produto) {
                return ApiResponse::notFound('Produto não encontrado');
            }

            $updated = $this->produtoService->updateProduct($id, $request->validated());
            
            if ($updated) {
                $produto = $this->produtoService->getProductById($id);
                return ApiResponse::success($produto, 'Produto atualizado com sucesso');
            }

            return ApiResponse::error('Erro ao atualizar produto');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao atualizar produto: ' . $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $produto = $this->produtoService->getProductById($id);
            
            if (!$produto) {
                return ApiResponse::notFound('Produto não encontrado');
            }

            $deleted = $this->produtoService->deleteProduct($id);
            
            if ($deleted) {
                return ApiResponse::success(null, 'Produto excluído com sucesso');
            }

            return ApiResponse::error('Erro ao excluir produto');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao excluir produto: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        try {
            $term = $request->get('q');
            
            if (!$term) {
                return ApiResponse::error('Termo de busca é obrigatório');
            }

            $produtos = $this->produtoService->searchProducts($term);
            return ApiResponse::success($produtos, 'Busca realizada com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao buscar produtos: ' . $e->getMessage());
        }
    }

    public function filterByPrice(Request $request)
    {
        try {
            $minPrice = $request->get('min_price');
            $maxPrice = $request->get('max_price');
            
            if (!$minPrice || !$maxPrice) {
                return ApiResponse::error('Preço mínimo e máximo são obrigatórios');
            }

            $produtos = $this->produtoService->filterProductsByPrice($minPrice, $maxPrice);
            return ApiResponse::success($produtos, 'Filtro por preço aplicado com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao filtrar produtos por preço: ' . $e->getMessage());
        }
    }

    public function filterByStock(Request $request)
    {
        try {
            $minStock = $request->get('min_stock');
            
            if ($minStock === null) {
                return ApiResponse::error('Quantidade mínima de estoque é obrigatória');
            }

            $produtos = $this->produtoService->filterProductsByStock($minStock);
            return ApiResponse::success($produtos, 'Filtro por estoque aplicado com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao filtrar produtos por estoque: ' . $e->getMessage());
        }
    }
}