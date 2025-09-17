<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProdutoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    /** @test */
    public function it_can_create_a_produto()
    {
        $produto = Produto::create([
            'nome' => 'Produto Teste',
            'descricao' => 'Descrição do produto teste',
            'preco' => 99.99,
            'quantidade_estoque' => 10
        ]);

        $this->assertInstanceOf(Produto::class, $produto);
        $this->assertEquals('Produto Teste', $produto->nome);
        $this->assertEquals('Descrição do produto teste', $produto->descricao);
        $this->assertEquals(99.99, $produto->preco);
        $this->assertEquals(10, $produto->quantidade_estoque);
    }

    /** @test */
    public function it_can_update_a_produto()
    {
        $produto = Produto::create([
            'nome' => 'Produto Original',
            'descricao' => 'Descrição original',
            'preco' => 50.00,
            'quantidade_estoque' => 5
        ]);

        $produto->update([
            'nome' => 'Produto Atualizado',
            'preco' => 75.50,
            'quantidade_estoque' => 15
        ]);

        $this->assertEquals('Produto Atualizado', $produto->fresh()->nome);
        $this->assertEquals(75.50, $produto->fresh()->preco);
        $this->assertEquals(15, $produto->fresh()->quantidade_estoque);
    }

    /** @test */
    public function it_can_delete_a_produto()
    {
        $produto = Produto::create([
            'nome' => 'Produto para Deletar',
            'descricao' => 'Este produto será deletado',
            'preco' => 25.00,
            'quantidade_estoque' => 3
        ]);

        $produtoId = $produto->id;
        $produto->delete();

        $this->assertSoftDeleted('produtos', ['id' => $produtoId]);
    }

}
