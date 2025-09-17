# API RESTful - First Product Manager

## Visão Geral

Esta API RESTful permite o gerenciamento completo de produtos com autenticação via token. Todos os endpoints retornam respostas padronizadas no formato:

```json
{
    "success": true|false,
    "message": "Mensagem descritiva",
    "data": {}|null,
    "errors": {}|null
}
```

## Autenticação

A API utiliza autenticação via token Bearer. Para acessar endpoints protegidos, inclua o header:

```
Authorization: Bearer {seu_token}
```

## Endpoints

### Autenticação

#### POST /api/auth/login
Realiza login e retorna token de acesso.

**Request:**
```json
{
    "email": "admin@teste.com",
    "password": "password"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login realizado com sucesso",
    "data": {
        "user": {
            "id": 1,
            "name": "Administrador",
            "email": "admin@teste.com"
        },
        "token": "1|abc123...",
        "token_type": "Bearer"
    }
}
```

#### POST /api/auth/logout
Realiza logout (requer autenticação).

**Response (200):**
```json
{
    "success": true,
    "message": "Logout realizado com sucesso",
    "data": null
}
```

#### GET /api/auth/me
Retorna informações do usuário autenticado.

**Response (200):**
```json
{
    "success": true,
    "message": "Usuário autenticado",
    "data": {
        "id": 1,
        "name": "Administrador",
        "email": "admin@teste.com"
    }
}
```

### Produtos

#### GET /api/produtos
Lista todos os produtos (com paginação).

**Query Parameters:**
- `per_page`: Número de itens por página (padrão: 15)
- `search`: Termo de busca
- `min_price`: Preço mínimo
- `max_price`: Preço máximo
- `min_stock`: Quantidade mínima em estoque

**Response (200):**
```json
{
    "success": true,
    "message": "Produtos listados com sucesso",
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "nome": "Smartphone Samsung Galaxy S23",
                "descricao": "Smartphone Android...",
                "preco": "2999.99",
                "quantidade_estoque": 15,
            }
        ],
        "total": 10,
        "per_page": 15
    }
}
```

#### GET /api/produtos/{id}
Retorna um produto específico.

**Response (200):**
```json
{
    "success": true,
    "message": "Produto encontrado com sucesso",
    "data": {
        "id": 1,
        "nome": "Smartphone Samsung Galaxy S23",
        "descricao": "Smartphone Android...",
        "preco": "2999.99",
        "quantidade_estoque": 15
    }
}
```

#### POST /api/produtos
Cria um novo produto.

**Request:**
```json
{
    "nome": "Novo Produto",
    "descricao": "Descrição do produto",
    "preco": 99.99,
    "quantidade_estoque": 10
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Produto criado com sucesso",
    "data": {
        "id": 11,
        "nome": "Novo Produto",
        "descricao": "Descrição do produto",
        "preco": "99.99",
        "quantidade_estoque": 10
    }
}
```

#### PUT /api/produtos/{id}
Atualiza um produto existente.

**Request:**
```json
{
    "nome": "Produto Atualizado",
    "preco": 149.99,
    "quantidade_estoque": 20
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Produto atualizado com sucesso",
    "data": {
        "id": 11,
        "nome": "Produto Atualizado",
        "preco": "149.99",
        "quantidade_estoque": 20
    }
}
```

#### DELETE /api/produtos/{id}
Remove um produto.

**Response (200):**
```json
{
    "success": true,
    "message": "Produto excluído com sucesso",
    "data": null
}
```

### Filtros e Buscas

#### GET /api/produtos/search?q={termo}
Busca produtos por termo.

#### GET /api/produtos/filter/price?min_price={min}&max_price={max}
Filtra produtos por faixa de preço.

#### GET /api/produtos/filter/stock?min_stock={min}
Filtra produtos por quantidade mínima em estoque.

## Códigos de Status HTTP

- `200` - Sucesso
- `201` - Criado com sucesso
- `400` - Erro na requisição
- `401` - Não autorizado
- `403` - Acesso negado
- `404` - Não encontrado
- `422` - Erro de validação
- `500` - Erro interno do servidor

## Exemplos de Uso

### 1. Login e listagem de produtos

```bash
# 1. Fazer login
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@teste.com","password":"password"}'

# 2. Usar o token retornado para listar produtos
curl -H "Authorization: Bearer {seu_token}" \
  http://localhost:8080/api/produtos
```

### 2. Criar um novo produto

```bash
curl -X POST http://localhost:8080/api/produtos \
  -H "Authorization: Bearer {seu_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Novo Produto",
    "descricao": "Descrição do produto",
    "preco": 99.99,
    "quantidade_estoque": 10
  }'
```

### 3. Buscar produtos

```bash
curl -H "Authorization: Bearer {seu_token}" \
  "http://localhost:8080/api/produtos/search?q=samsung"
```

## Validações

### Produto
- `nome`: obrigatório, string, máximo 255 caracteres, único
- `descricao`: opcional, string
- `preco`: obrigatório, numérico, mínimo 0
- `quantidade_estoque`: obrigatório, inteiro, mínimo 0

### Autenticação
- `email`: obrigatório, formato de email válido
- `password`: obrigatório, string
