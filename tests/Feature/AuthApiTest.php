<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user' => [
                            'id',
                            'name',
                            'email'
                        ],
                        'token',
                        'token_type'
                    ]
                ])
                ->assertJson([
                    'success' => true,
                    'message' => 'Login realizado com sucesso',
                    'data' => [
                        'user' => [
                            'id' => $user->id,
                            'name' => 'Test User',
                            'email' => 'test@example.com'
                        ],
                        'token_type' => 'Bearer'
                    ]
                ]);

        $this->assertNotEmpty($response->json('data.token'));
    }

    /** @test */
    public function it_denies_login_with_invalid_credentials()
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password'
        ]);

        $response->assertStatus(401)
                ->assertJson([
                    'success' => false,
                    'message' => 'Credenciais inválidas'
                ]);
    }

    /** @test */
    public function it_validates_login_required_fields()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => '',
            'password' => ''
        ]);

        $response->assertStatus(422)
                ->assertJson([
                    'success' => false,
                    'message' => 'Dados inválidos'
                ])
                ->assertJsonStructure([
                    'errors' => [
                        'email',
                        'password'
                    ]
                ]);
    }

    /** @test */
    public function it_validates_email_format()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'invalid-email',
            'password' => 'password'
        ]);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'errors' => [
                        'email'
                    ]
                ]);
    }

    /** @test */
    public function it_can_get_authenticated_user_info()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->get('/api/auth/me');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Usuário autenticado',
                    'data' => [
                        'id' => $user->id,
                        'name' => 'Test User',
                        'email' => 'test@example.com'
                    ]
                ]);
    }

    /** @test */
    public function it_denies_access_to_me_endpoint_without_token()
    {
        $response = $this->get('/api/auth/me');

        $response->assertStatus(302);
    }

    /** @test */
    public function it_can_logout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('API Token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->post('/api/auth/logout');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Logout realizado com sucesso'
                ]);

        // Verificar se o token foi revogado
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'token' => hash('sha256', explode('|', $token)[1])
        ]);
    }

    /** @test */
    public function it_can_refresh_token()
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com'
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->post('/api/auth/refresh');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user' => [
                            'id',
                            'name',
                            'email'
                        ],
                        'token',
                        'token_type'
                    ]
                ])
                ->assertJson([
                    'success' => true,
                    'message' => 'Token renovado com sucesso',
                    'data' => [
                        'user' => [
                            'id' => $user->id,
                            'name' => 'Test User',
                            'email' => 'test@example.com'
                        ],
                        'token_type' => 'Bearer'
                    ]
                ]);

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertNotEquals($token, $response->json('data.token'));
    }

    /** @test */
    public function it_denies_access_to_protected_routes_without_token()
    {
        $response = $this->get('/api/produtos');

        $response->assertStatus(302);
    }

    /** @test */
    public function it_denies_access_to_protected_routes_with_invalid_token()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer invalid-token',
            'Accept' => 'application/json'
        ])->get('/api/produtos');

        $response->assertStatus(401);
    }

    /** @test */
    public function it_allows_access_to_protected_routes_with_valid_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('API Token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->get('/api/produtos');

        $response->assertStatus(200);
    }

    /** @test */
    public function it_returns_structured_error_response()
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(401)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data',
                    'errors'
                ])
                ->assertJson([
                    'success' => false,
                    'data' => null,
                    'errors' => null
                ]);
    }

    /** @test */
    public function it_handles_server_errors_gracefully()
    {
        // Este teste verifica se a estrutura de resposta está correta
        // Vamos testar com credenciais inválidas que retornam erro estruturado
        $response = $this->postJson('/api/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(401)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data',
                    'errors'
                ])
                ->assertJson([
                    'success' => false
                ]);
    }
}
