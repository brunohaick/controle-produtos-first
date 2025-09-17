<?php

namespace App\Repositories;

use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;

class ProdutoRepository
{
    protected $model;

    public function __construct(Produto $model)
    {
        $this->model = $model;
    }

    public function getAllProducts()
    {
        return $this->model->orderBy('nome', 'asc')->get();
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $produto = $this->find($id);
        if (!$produto) {
            return false;
        }
        return $produto->update($data);
    }

    public function delete(int $id)
    {
        $produto = $this->find($id);
        if (!$produto) {
            return false;
        }
        return $produto->delete();
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model->paginate($perPage);
    }

    public function search(string $term)
    {
        return $this->model->where('nome', 'like', "%{$term}%")
            ->orWhere('descricao', 'like', "%{$term}%")
            ->get();
    }

    public function filterByPrice(float $minPrice, float $maxPrice)
    {
        return $this->model->whereBetween('preco', [$minPrice, $maxPrice])
            ->get();
    }

    public function filterByStock(int $minStock)
    {
        return $this->model->where('quantidade_estoque', '>=', $minStock)
            ->get();
    }

    public function getProdutosDataTable(array $filters = [])
    {
        $query = $this->model->newQuery()
            ->select(
                'id',
                'nome',
                'descricao',
                'preco',
                'quantidade_estoque as estoque'
            );

        if (isset($filters['nome']) && !empty($filters['nome'])) {
            $query->where('nome', 'like', "%{$filters['nome']}%");
        }

        if (isset($filters['descricao']) && !empty($filters['descricao'])) {
            $query->where('descricao', 'like', "%{$filters['descricao']}%");
        }

        if (isset($filters['preco_min']) && !empty($filters['preco_min'])) {
            $precoMin = str_replace(['R$', '.', ','], ['', '', '.'], $filters['preco_min']);
            $query->where('preco', '>=', (float) $precoMin);
        }

        if (isset($filters['preco_max']) && !empty($filters['preco_max'])) {
            $precoMax = str_replace(['R$', '.', ','], ['', '', '.'], $filters['preco_max']);
            $query->where('preco', '<=', (float) $precoMax);
        }

        if (isset($filters['estoque_min']) && !empty($filters['estoque_min'])) {
            $query->where('quantidade_estoque', '>=', (int) $filters['estoque_min']);
        }

        return $query->orderBy('nome', 'asc')->get();
    }

    public function getActiveProducts()
    {
        return $this->model->whereNull('deleted_at')->get();
    }
}
