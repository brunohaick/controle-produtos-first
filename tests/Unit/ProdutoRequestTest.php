<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\Api\ProdutoRequest;
use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;

class ProdutoRequestTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $produto;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->produto = Produto::create([
            'nome' => 'Produto Existente',
            'preco' => 100.00,
            'quantidade_estoque' => 10
        ]);
    }

    /** @test */
    public function it_validates_required_fields()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertArrayHasKey('nome', $rules);
        $this->assertArrayHasKey('preco', $rules);
        $this->assertArrayHasKey('quantidade_estoque', $rules);
        
        $this->assertStringContainsString('required', $rules['nome']);
        $this->assertStringContainsString('required', $rules['preco']);
        $this->assertStringContainsString('required', $rules['quantidade_estoque']);
    }

    /** @test */
    public function it_validates_nome_is_string()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('string', $rules['nome']);
    }

    /** @test */
    public function it_validates_nome_max_length()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('max:255', $rules['nome']);
    }

    /** @test */
    public function it_validates_nome_is_unique()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('unique:produtos,nome', $rules['nome']);
    }

    /** @test */
    public function it_validates_preco_is_numeric()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('numeric', $rules['preco']);
    }

    /** @test */
    public function it_validates_preco_minimum_value()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('min:0', $rules['preco']);
    }

    /** @test */
    public function it_validates_quantidade_estoque_is_integer()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('integer', $rules['quantidade_estoque']);
    }

    /** @test */
    public function it_validates_quantidade_estoque_minimum_value()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('min:0', $rules['quantidade_estoque']);
    }

    /** @test */
    public function it_allows_descricao_to_be_nullable()
    {
        $rules = (new ProdutoRequest())->rules();
        
        $this->assertStringContainsString('nullable', $rules['descricao']);
    }

    /** @test */
    public function it_has_custom_validation_messages()
    {
        $messages = (new ProdutoRequest())->messages();
        
        $this->assertArrayHasKey('nome.required', $messages);
        $this->assertArrayHasKey('nome.unique', $messages);
        $this->assertArrayHasKey('preco.required', $messages);
        $this->assertArrayHasKey('preco.min', $messages);
        $this->assertArrayHasKey('quantidade_estoque.required', $messages);
        $this->assertArrayHasKey('quantidade_estoque.min', $messages);
    }

    /** @test */
    public function it_passes_validation_with_valid_data()
    {
        $data = [
            'nome' => 'Produto Válido',
            'descricao' => 'Descrição do produto',
            'preco' => 99.99,
            'quantidade_estoque' => 10
        ];

        $request = new ProdutoRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->passes());
    }

    /** @test */
    public function it_fails_validation_with_empty_nome()
    {
        $data = [
            'nome' => '',
            'preco' => 99.99,
            'quantidade_estoque' => 10
        ];

        $request = new ProdutoRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('nome', $validator->errors()->toArray());
    }

    /** @test */
    public function it_fails_validation_with_negative_preco()
    {
        $data = [
            'nome' => 'Produto Teste',
            'preco' => -10.00,
            'quantidade_estoque' => 10
        ];

        $request = new ProdutoRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('preco', $validator->errors()->toArray());
    }

    /** @test */
    public function it_fails_validation_with_negative_quantidade_estoque()
    {
        $data = [
            'nome' => 'Produto Teste',
            'preco' => 99.99,
            'quantidade_estoque' => -5
        ];

        $request = new ProdutoRequest();
        $validator = Validator::make($data, $request->rules(), $request->messages());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('quantidade_estoque', $validator->errors()->toArray());
    }
}
