<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Produto;
use App\Repositories\ProdutoRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;

class ProdutoRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $produtoRepository;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->produtoRepository = new ProdutoRepository(new Produto());
    }

    /** @test */
    public function it_can_get_all_products()
    {
        Produto::create([
            'nome' => 'Produto 1',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ]);

        Produto::create([
            'nome' => 'Produto 2',
            'preco' => 200.00,
            'quantidade_estoque' => 20
        ]);

        $produtos = $this->produtoRepository->all();

        $this->assertCount(2, $produtos);
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $produtos);
    }

    /** @test */
    public function it_can_find_product_by_id()
    {
        $produto = Produto::create([
            'nome' => 'Produto Teste',
            'preco' => 150.00,
            'quantidade_estoque' => 15
        ]);

        $foundProduto = $this->produtoRepository->find($produto->id);

        $this->assertInstanceOf(Produto::class, $foundProduto);
        $this->assertEquals($produto->id, $foundProduto->id);
        $this->assertEquals('Produto Teste', $foundProduto->nome);
    }

    /** @test */
    public function it_returns_null_for_non_existent_product()
    {
        $produto = $this->produtoRepository->find(999);

        $this->assertNull($produto);
    }

    /** @test */
    public function it_can_create_a_product()
    {
        $data = [
            'nome' => 'Novo Produto',
            'descricao' => 'Descrição do novo produto',
            'preco' => 99.99,
            'quantidade_estoque' => 25
        ];

        $produto = $this->produtoRepository->create($data);

        $this->assertInstanceOf(Produto::class, $produto);
        $this->assertEquals('Novo Produto', $produto->nome);
        $this->assertEquals(99.99, $produto->preco);
        $this->assertEquals(25, $produto->quantidade_estoque);
        $this->assertDatabaseHas('produtos', $data);
    }

    /** @test */
    public function it_can_update_a_product()
    {
        $produto = Produto::create([
            'nome' => 'Produto Original',
            'preco' => 50.00,
            'quantidade_estoque' => 10
        ]);

        $data = [
            'nome' => 'Produto Atualizado',
            'preco' => 75.50,
            'quantidade_estoque' => 20
        ];

        $result = $this->produtoRepository->update($produto->id, $data);

        $this->assertTrue($result);
        
        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'nome' => 'Produto Atualizado',
            'preco' => 75.50,
            'quantidade_estoque' => 20
        ]);
    }

    /** @test */
    public function it_returns_false_when_updating_non_existent_product()
    {
        $data = [
            'nome' => 'Produto Inexistente',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ];

        $result = $this->produtoRepository->update(999, $data);

        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_delete_a_product()
    {
        $produto = Produto::create([
            'nome' => 'Produto para Deletar',
            'preco' => 30.00,
            'quantidade_estoque' => 5
        ]);

        $result = $this->produtoRepository->delete($produto->id);

        $this->assertTrue($result);
        $this->assertSoftDeleted('produtos', ['id' => $produto->id]);
    }

    /** @test */
    public function it_returns_false_when_deleting_non_existent_product()
    {
        $result = $this->produtoRepository->delete(999);

        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_paginate_products()
    {
        // Criar 25 produtos para testar paginação
        for ($i = 1; $i <= 25; $i++) {
            Produto::create([
                'nome' => "Produto {$i}",
                'preco' => 100.00 + $i,
                'quantidade_estoque' => 10 + $i
            ]);
        }

        $produtos = $this->produtoRepository->paginate(10);

        $this->assertInstanceOf(LengthAwarePaginator::class, $produtos);
        $this->assertEquals(10, $produtos->count());
        $this->assertEquals(25, $produtos->total());
        $this->assertEquals(3, $produtos->lastPage());
    }

    /** @test */
    public function it_can_search_products()
    {
        Produto::create([
            'nome' => 'Smartphone Samsung',
            'descricao' => 'Celular Android',
            'preco' => 1000.00,
            'quantidade_estoque' => 10
        ]);

        Produto::create([
            'nome' => 'Notebook Dell',
            'descricao' => 'Computador portátil',
            'preco' => 2000.00,
            'quantidade_estoque' => 5
        ]);

        $result = $this->produtoRepository->search('Samsung');

        $this->assertCount(1, $result);
        $this->assertEquals('Smartphone Samsung', $result->first()->nome);
    }

    /** @test */
    public function it_can_search_products_by_description()
    {
        Produto::create([
            'nome' => 'Produto A',
            'descricao' => 'Descrição com palavra Android',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ]);

        Produto::create([
            'nome' => 'Produto B',
            'descricao' => 'Outra descrição',
            'preco' => 200.00,
            'quantidade_estoque' => 5
        ]);

        $result = $this->produtoRepository->search('Android');

        $this->assertCount(1, $result);
        $this->assertEquals('Produto A', $result->first()->nome);
    }

    /** @test */
    public function it_can_filter_products_by_price()
    {
        Produto::create([
            'nome' => 'Produto Barato',
            'preco' => 50.00,
            'quantidade_estoque' => 10
        ]);

        Produto::create([
            'nome' => 'Produto Caro',
            'preco' => 500.00,
            'quantidade_estoque' => 5
        ]);

        $result = $this->produtoRepository->filterByPrice(100, 600);

        $this->assertCount(1, $result);
        $this->assertEquals('Produto Caro', $result->first()->nome);
    }

    /** @test */
    public function it_can_filter_products_by_stock()
    {
        Produto::create([
            'nome' => 'Produto com Estoque Baixo',
            'preco' => 100.00,
            'quantidade_estoque' => 5
        ]);

        Produto::create([
            'nome' => 'Produto com Estoque Alto',
            'preco' => 200.00,
            'quantidade_estoque' => 50
        ]);

        $result = $this->produtoRepository->filterByStock(20);

        $this->assertCount(1, $result);
        $this->assertEquals('Produto com Estoque Alto', $result->first()->nome);
    }

    /** @test */
    public function it_can_get_active_products()
    {
        $produto1 = Produto::create([
            'nome' => 'Produto Ativo',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ]);

        $produto2 = Produto::create([
            'nome' => 'Produto Inativo',
            'preco' => 200.00,
            'quantidade_estoque' => 20
        ]);

        // Soft delete do segundo produto
        $produto2->delete();

        $result = $this->produtoRepository->getActiveProducts();

        $this->assertCount(1, $result);
        $this->assertEquals('Produto Ativo', $result->first()->nome);
    }
}
