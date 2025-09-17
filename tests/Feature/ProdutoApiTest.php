<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class ProdutoApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        $this->token = $this->user->createToken('API Token')->plainTextToken;
    }

    /** @test */
    public function it_can_list_products_with_authentication(): void
    {
        // Criar produtos de teste
        Produto::create([
            'nome' => 'Produto 1',
            'preco' => 100.00,
            'quantidade_estoque' => 10,
            'usuario_cadastro_id' => $this->user->id
        ]);

        Produto::create([
            'nome' => 'Produto 2',
            'preco' => 200.00,
            'quantidade_estoque' => 20,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'current_page',
                        'data' => [
                            '*' => [
                                'id',
                                'nome',
                                'descricao',
                                'preco',
                                'quantidade_estoque'
                            ]
                        ]
                    ]
                ])
                ->assertJson([
                    'success' => true,
                    'message' => 'Produtos listados com sucesso'
                ]);
    }

    /** @test */
    public function it_denies_access_without_authentication()
    {
        $response = $this->get('/api/produtos');

        $response->assertStatus(302);
    }

    /** @test */
    public function it_can_show_a_specific_product()
    {
        $produto = Produto::create([
            'nome' => 'Produto Específico',
            'descricao' => 'Descrição do produto específico',
            'preco' => 150.00,
            'quantidade_estoque' => 15,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get("/api/produtos/{$produto->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Produto encontrado com sucesso',
                    'data' => [
                        'id' => $produto->id,
                        'nome' => 'Produto Específico',
                        'descricao' => 'Descrição do produto específico',
                        'preco' => '150.00',
                        'quantidade_estoque' => 15
                    ]
                ]);
    }

    /** @test */
    public function it_returns_404_for_non_existent_product()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos/999');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Produto não encontrado'
                ]);
    }

    /** @test */
    public function it_can_create_a_new_product()
    {
        $data = [
            'nome' => 'Novo Produto',
            'descricao' => 'Descrição do novo produto',
            'preco' => 99.99,
            'quantidade_estoque' => 25
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->post('/api/produtos', $data);

        $response->assertStatus(201)
                ->assertJson([
                    'success' => true,
                    'message' => 'Produto criado com sucesso'
                ])
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'nome',
                        'descricao',
                        'preco',
                        'quantidade_estoque'
                    ]
                ]);

        $this->assertDatabaseHas('produtos', [
            'nome' => 'Novo Produto',
            'preco' => 99.99,
            'quantidade_estoque' => 25
        ]);
    }

    /** @test */
    public function it_can_update_an_existing_product()
    {
        $produto = Produto::create([
            'nome' => 'Produto Original',
            'preco' => 50.00,
            'quantidade_estoque' => 10,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $data = [
            'nome' => 'Produto Atualizado',
            'preco' => 75.50,
            'quantidade_estoque' => 20
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->put("/api/produtos/{$produto->id}", $data);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Produto atualizado com sucesso'
                ]);

        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'nome' => 'Produto Atualizado',
            'preco' => 75.50,
            'quantidade_estoque' => 20
        ]);
    }

    /** @test */
    public function it_can_delete_a_product()
    {
        $produto = Produto::create([
            'nome' => 'Produto para Deletar',
            'preco' => 30.00,
            'quantidade_estoque' => 5,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->delete("/api/produtos/{$produto->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Produto excluído com sucesso'
                ]);

        $this->assertSoftDeleted('produtos', ['id' => $produto->id]);
    }

    /** @test */
    public function it_can_search_products()
    {
        Produto::create([
            'nome' => 'Smartphone Samsung',
            'descricao' => 'Celular Android',
            'preco' => 1000.00,
            'quantidade_estoque' => 10,
            'usuario_cadastro_id' => $this->user->id
        ]);

        Produto::create([
            'nome' => 'Notebook Dell',
            'descricao' => 'Computador portátil',
            'preco' => 2000.00,
            'quantidade_estoque' => 5,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos/search?q=Samsung');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Busca realizada com sucesso'
                ])
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.nome', 'Smartphone Samsung');
    }

    /** @test */
    public function it_can_filter_products_by_price()
    {
        Produto::create([
            'nome' => 'Produto Barato',
            'preco' => 50.00,
            'quantidade_estoque' => 10,
            'usuario_cadastro_id' => $this->user->id
        ]);

        Produto::create([
            'nome' => 'Produto Caro',
            'preco' => 500.00,
            'quantidade_estoque' => 5,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos/filter/price?min_price=100&max_price=600');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Filtro por preço aplicado com sucesso'
                ])
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.nome', 'Produto Caro');
    }

    /** @test */
    public function it_can_filter_products_by_stock()
    {
        Produto::create([
            'nome' => 'Produto com Estoque Baixo',
            'preco' => 100.00,
            'quantidade_estoque' => 5,
            'usuario_cadastro_id' => $this->user->id
        ]);

        Produto::create([
            'nome' => 'Produto com Estoque Alto',
            'preco' => 200.00,
            'quantidade_estoque' => 50,
            'usuario_cadastro_id' => $this->user->id
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos/filter/stock?min_stock=20');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Filtro por estoque aplicado com sucesso'
                ])
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.nome', 'Produto com Estoque Alto');
    }

    /** @test */
    public function it_returns_paginated_results()
    {
        // Criar 25 produtos para testar paginação
        for ($i = 1; $i <= 25; $i++) {
            Produto::create([
                'nome' => "Produto {$i}",
                'preco' => 100.00 + $i,
                'quantidade_estoque' => 10 + $i,
                'usuario_cadastro_id' => $this->user->id
            ]);
        }

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json'
        ])->get('/api/produtos?per_page=10');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'current_page',
                        'data',
                        'first_page_url',
                        'last_page',
                        'last_page_url',
                        'links',
                        'next_page_url',
                        'path',
                        'per_page',
                        'prev_page_url',
                        'to',
                        'total'
                    ]
                ])
                ->assertJsonPath('data.per_page', 10)
                ->assertJsonPath('data.total', 25)
                ->assertJsonCount(10, 'data.data');
    }
}
