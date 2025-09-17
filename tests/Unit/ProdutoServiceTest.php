<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Produto;
use App\Services\ProdutoService;
use App\Repositories\ProdutoRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

class ProdutoServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $produtoService;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->produtoService = new ProdutoService(new ProdutoRepository(new Produto()));
    }

    /** @test */
    public function it_can_get_all_products()
    {
        // Criar produtos de teste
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

        $produtos = $this->produtoService->getAllProducts();

        $this->assertCount(2, $produtos);
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $produtos);
    }

    /** @test */
    public function it_can_get_product_by_id()
    {
        $produto = Produto::create([
            'nome' => 'Produto Teste',
            'preco' => 150.00,
            'quantidade_estoque' => 15
        ]);

        $foundProduto = $this->produtoService->getProductById($produto->id);

        $this->assertInstanceOf(Produto::class, $foundProduto);
        $this->assertEquals($produto->id, $foundProduto->id);
        $this->assertEquals('Produto Teste', $foundProduto->nome);
    }

    /** @test */
    public function it_returns_null_for_non_existent_product()
    {
        $produto = $this->produtoService->getProductById(999);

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

        $produto = $this->produtoService->createProduct($data);

        $this->assertInstanceOf(Produto::class, $produto);
        $this->assertEquals('Novo Produto', $produto->nome);
        $this->assertEquals(99.99, $produto->preco);
        $this->assertEquals(25, $produto->quantidade_estoque);
    }

    /** @test */
    public function it_throws_validation_exception_for_invalid_data()
    {
        $this->expectException(ValidationException::class);

        $data = [
            'nome' => '',
            'preco' => -10,
            'quantidade_estoque' => -5
        ];

        $this->produtoService->createProduct($data);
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

        $result = $this->produtoService->updateProduct($produto->id, $data);

        $this->assertTrue($result);
        
        $updatedProduto = $produto->fresh();
        $this->assertEquals('Produto Atualizado', $updatedProduto->nome);
        $this->assertEquals(75.50, $updatedProduto->preco);
        $this->assertEquals(20, $updatedProduto->quantidade_estoque);
    }

    /** @test */
    public function it_returns_false_when_updating_non_existent_product()
    {
        $data = [
            'nome' => 'Produto Inexistente',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ];

        $result = $this->produtoService->updateProduct(999, $data);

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

        $result = $this->produtoService->deleteProduct($produto->id);

        $this->assertTrue($result);
        $this->assertSoftDeleted('produtos', ['id' => $produto->id]);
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

        $result = $this->produtoService->searchProducts('Samsung');

        $this->assertCount(1, $result);
        $this->assertEquals('Smartphone Samsung', $result->first()->nome);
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

        $result = $this->produtoService->filterProductsByPrice(100, 600);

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

        $result = $this->produtoService->filterProductsByStock(20);

        $this->assertCount(1, $result);
        $this->assertEquals('Produto com Estoque Alto', $result->first()->nome);
    }
}
