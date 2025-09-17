<?php

namespace App\Services;

use App\Repositories\ProdutoRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProdutoService
{
    protected $produtoRepository;

    public function __construct(ProdutoRepository $produtoRepository)
    {
        $this->produtoRepository = $produtoRepository;
    }

    public function getAllProducts()
    {
        return $this->produtoRepository->getAllProducts();
    }

    public function getProductById($id)
    {
        return $this->produtoRepository->find((int) $id);
    }

    public function createProduct(array $data)
    {
        $this->validateProductData($data);
        
        return $this->produtoRepository->create($data);
    }

    public function updateProduct($id, array $data)
    {
        $this->validateProductData($data, (int) $id);
        
        return $this->produtoRepository->update((int) $id, $data);
    }

    public function deleteProduct($id)
    {
        return $this->produtoRepository->delete((int) $id);
    }

    public function getPaginatedProducts(int $perPage = 15)
    {
        return $this->produtoRepository->paginate($perPage);
    }

    public function searchProducts(string $term)
    {
        return $this->produtoRepository->search($term);
    }

    public function filterProductsByPrice(float $minPrice, float $maxPrice)
    {
        return $this->produtoRepository->filterByPrice($minPrice, $maxPrice);
    }

    public function filterProductsByStock(int $minStock)
    {
        return $this->produtoRepository->filterByStock($minStock);
    }

    private function validateProductData(array $data, int $id = null)
    {
        $rules = [
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'quantidade_estoque' => 'required|integer|min:0',
        ];

        if ($id) {
            $rules['nome'] .= '|unique:produtos,nome,' . $id;
        } else {
            $rules['nome'] .= '|unique:produtos,nome';
        }

        $validator = Validator::make($data, $rules, [
            'nome.required' => 'O nome do produto é obrigatório.',
            'nome.unique' => 'Já existe um produto com este nome.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.min' => 'O preço deve ser maior que zero.',
            'quantidade_estoque.required' => 'A quantidade em estoque é obrigatória.',
            'quantidade_estoque.min' => 'A quantidade em estoque não pode ser negativa.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
    }

    public function getProdutosDataTable(array $filters = [])
    {
        return $this->produtoRepository->getProdutosDataTable($filters);
    }

}
