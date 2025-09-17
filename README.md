# First Product Manager

Sistema de gerenciamento de produtos desenvolvido em Laravel com Docker para o teste técnico da First Decision.

## 📋 Funcionalidades

### ✅ Requisitos Funcionais Implementados

- **Entidade Produto** com os seguintes atributos:
  - Nome (string, obrigatório, único)
  - Descrição (string, opcional)
  - Preço (decimal, obrigatório, positivo)
  - Quantidade em Estoque (inteiro, obrigatório, não negativo)

- **Ambiente Docker** configurado com:
  - Laravel 11 + PHP 8.2
  - MySQL 8.0
  - Nginx

- **Sistema de Autenticação**:
  - Login web e API
  - Proteção de rotas web e API
  - **Login Web:** Username `admin` / Senha `password`
  - **Login API:** Email `admin@teste.com` / Senha `password`

- **CRUD Web Completo**:
  - Listagem com paginação e busca
  - Criação, edição, visualização e exclusão de produtos
  - Filtros por preço e estoque
  - Interface com Bootstrap

- **API RESTful Protegida**:
  - Endpoints para todas as operações CRUD
  - Autenticação via Laravel Sanctum
  - Estrutura de resposta padronizada
  - Filtros e paginação

- **Validações**:
  - Frontend: Validação em tempo real nos formulários
  - Backend: Validação robusta nos controllers
  - Mensagens de erro personalizadas

### 🎯 Diferenciais Implementados

- **Princípios SOLID** aplicados:
  - Single Responsibility: Controllers focados em uma responsabilidade
  - Open/Closed: Uso de scopes no model para extensibilidade
  - Interface Segregation: Controllers específicos para web e API
  - Dependency Inversion: Injeção de dependências do Laravel

- **Arquitetura Limpa**:
  - Repository Pattern para acesso a dados
  - Service Layer para lógica de negócio
  - FormRequest para validações
  - ApiResponse para padronização de respostas

- **Testes Automatizados**:
  - 36 testes unitários (Models, Services, Repositories, Requests)
  - 24 testes de integração (API endpoints)
  - Cobertura completa das funcionalidades

- **Filtros Avançados**:
  - Busca por nome e descrição
  - Filtro por faixa de preço
  - Filtro por quantidade de estoque

## 🚀 Como Executar

### Pré-requisitos
- Docker e Docker Compose instalados
- Git

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd first-produtos
```

### 2. Suba os containers
```bash
docker-compose up -d
```

### 3. Execute as migrações e seeders
```bash
docker exec -it first-product-manager-app php artisan migrate --seed
```

### 4. Acesse a aplicação
- **URL Web:** http://localhost:8080
- **Username:** admin
- **Senha:** password

## 🧪 Como Executar os Testes

```bash
# Executar todos os testes
docker exec -it first-product-manager-app php artisan test

# Executar apenas testes unitários
docker exec -it first-product-manager-app php artisan test --testsuite=Unit

# Executar apenas testes de integração
docker exec -it first-product-manager-app php artisan test --testsuite=Feature

# Executar testes específicos
docker exec -it first-product-manager-app php artisan test tests/Feature/ProdutoApiTest.php
```

## 📡 API Endpoints

### Autenticação
Para usar a API, primeiro obtenha um token de autenticação:

```bash
# Login via API
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@teste.com", "password": "password"}'
```

### Endpoints da API

**Base URL:** `http://localhost:8080/api`

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/produtos` | Listar produtos (com filtros) |
| POST | `/produtos` | Criar produto |
| GET | `/produtos/{id}` | Visualizar produto |
| PUT | `/produtos/{id}` | Atualizar produto |
| DELETE | `/produtos/{id}` | Excluir produto |
| GET | `/produtos/search?q=termo` | Buscar produtos |
| GET | `/produtos/filter/price?min=10&max=100` | Filtrar por preço |
| GET | `/produtos/filter/stock?min=5` | Filtrar por estoque |

### Exemplos de Uso da API

```bash
# Listar produtos
curl -H "Authorization: Bearer SEU_TOKEN" \
  "http://localhost:8080/api/produtos"

# Buscar produtos
curl -H "Authorization: Bearer SEU_TOKEN" \
  "http://localhost:8080/api/produtos/search?q=Samsung"

# Criar produto
curl -X POST -H "Authorization: Bearer SEU_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"nome":"Produto Teste","descricao":"Descrição do produto","preco":99.90,"quantidade_estoque":10}' \
  http://localhost:8080/api/produtos

# Atualizar produto
curl -X PUT -H "Authorization: Bearer SEU_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"nome":"Produto Atualizado","preco":149.90,"quantidade_estoque":5}' \
  http://localhost:8080/api/produtos/1

# Excluir produto
curl -X DELETE -H "Authorization: Bearer SEU_TOKEN" \
  http://localhost:8080/api/produtos/1
```

## 👥 Gerenciamento de Usuários

### Inserir Usuários via Seeder

```bash
# Executar apenas o seeder de usuários
docker exec -it first-product-manager-app php artisan db:seed --class=UserSeeder

# Ou executar todos os seeders
docker exec -it first-product-manager-app php artisan db:seed
```

### Usuário Padrão Criado
- **Email:** admin@teste.com
- **Senha:** password
- **Nome:** Administrador
- **Username:** admin

### Criar Novos Usuários
Para criar novos usuários, você pode:

1. **Via Seeder** (recomendado para desenvolvimento):
```php
// database/seeders/UserSeeder.php
User::create([
    'name' => 'Novo Usuário',
    'username' => 'novo_usuario',
    'email' => 'novo@exemplo.com',
    'password' => Hash::make('senha123'),
]);
```

2. **Via Tinker** (para testes):
```bash
docker exec -it first-product-manager-app php artisan tinker
```
```php
User::create([
    'name' => 'Teste',
    'username' => 'teste',
    'email' => 'teste@exemplo.com',
    'password' => Hash::make('123456'),
]);
```

## 🏗️ Estrutura do Projeto

```
first-produtos/
├── app/
│   ├── Http/Controllers/
│   │   ├── ProdutoController.php           # Controller web
│   │   └── Api/
│   │       ├── ProdutoController.php       # Controller API
│   │       └── AuthController.php          # Controller autenticação
│   ├── Http/Requests/Api/
│   │   └── ProdutoRequest.php              # Validações API
│   ├── Http/Responses/
│   │   └── ApiResponse.php                 # Padronização respostas
│   ├── Models/
│   │   └── Produto.php                     # Model com SoftDeletes
│   ├── Repositories/
│   │   └── ProdutoRepository.php           # Acesso a dados
│   └── Services/
│       └── ProdutoService.php              # Lógica de negócio
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php         # Tabela usuários
│   │   └── create_produtos_table.php      # Tabela produtos
│   ├── factories/
│   │   ├── UserFactory.php                # Factory usuários
│   │   └── ProdutoFactory.php             # Factory produtos
│   └── seeders/
│       ├── UserSeeder.php                 # Seeder usuários
│       └── ProdutoSeeder.php              # Seeder produtos
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php                  # Layout principal
│   └── produtos/                          # Views do CRUD
├── routes/
│   ├── web.php                            # Rotas web protegidas
│   └── api.php                            # Rotas API protegidas
├── tests/
│   ├── Unit/                              # Testes unitários
│   │   ├── ProdutoTest.php
│   │   ├── ProdutoServiceTest.php
│   │   ├── ProdutoRepositoryTest.php
│   │   └── ProdutoRequestTest.php
│   └── Feature/                           # Testes de integração
│       ├── ProdutoApiTest.php
│       └── AuthApiTest.php
├── docker-compose.yml                     # Configuração Docker
└── Dockerfile                             # Imagem PHP-FPM
```

## 🔧 Tecnologias Utilizadas

- **Backend:** Laravel 11, PHP 8.2
- **Frontend:** Blade Templates, Bootstrap 5, jQuery
- **Banco de Dados:** MySQL 8.0
- **Containerização:** Docker, Docker Compose
- **Autenticação:** Laravel Sanctum
- **Testes:** PHPUnit (50 testes)
- **Validação:** FormRequest, Validator
- **Padrões:** Repository, Service Layer, SOLID

## 📊 Funcionalidades Extras

- **Filtros Avançados:** Busca por nome/descrição, faixa de preço e estoque
- **Interface Responsiva:** Design moderno e mobile-friendly
- **Validação em Tempo Real:** Feedback imediato nos formulários
- **Paginação:** Listagem otimizada com paginação
- **Soft Deletes:** Exclusão lógica de produtos
- **Confirmação de Exclusão:** Modal de confirmação para exclusões
- **Respostas Padronizadas:** Estrutura consistente da API
- **Testes Automatizados:** Cobertura completa de funcionalidades

## 🧪 Cobertura de Testes

### Testes Unitários (36 testes)
- **ProdutoTest:** Model, casting, fillable, SoftDeletes
- **ProdutoServiceTest:** Lógica de negócio, validações
- **ProdutoRepositoryTest:** Acesso a dados, filtros, paginação
- **ProdutoRequestTest:** Validações de entrada

### Testes de Integração (24 testes)
- **ProdutoApiTest:** Endpoints da API, autenticação, CRUD
- **AuthApiTest:** Login, logout, refresh token, proteção de rotas

## 🎯 Melhorias Futuras

- [ ] Implementar upload de imagens para produtos
- [ ] Adicionar relatórios de produtos
- [ ] Implementar histórico de alterações
- [ ] Adicionar notificações em tempo real
- [ ] Implementar cache para melhor performance
- [ ] Adicionar logs de auditoria
- [ ] Implementar rate limiting na API

## 📚 Documentação Adicional

### 📖 Arquivos de Documentação

- **`README.md`** - Documentação geral do projeto e instruções de uso
- **`ARCHITECTURE.md`** - Documentação da arquitetura e padrões utilizados
- **`API_DOCUMENTATION.md`** - Documentação completa da API RESTful
- **`POSTMAN_SETUP.md`** - Guia de configuração e uso do Postman
- **`First_Product_Manager_API.postman_collection.json`** - Coleção do Postman
- **`First_Product_Manager_Environment.postman_environment.json`** - Ambiente do Postman

### 📸 Screenshots do Sistema

O projeto inclui uma pasta `screenshots/` com imagens das principais telas e funcionalidades do sistema. Para visualizar:

- **Pasta**: `screenshots/`

### 🏗️ Arquitetura do Projeto

O projeto segue os princípios de **Clean Architecture** e **SOLID**. Para documentação detalhada da arquitetura, consulte o arquivo `ARCHITECTURE.md`.

**Estrutura principal:**
```
app/
├── Http/Controllers/
│   ├── ProdutoController.php           # Controller web
│   └── Api/
│       ├── ProdutoController.php       # Controller API
│       └── AuthController.php          # Controller autenticação
├── Http/Requests/Api/
│   └── ProdutoRequest.php              # Validações API
├── Http/Responses/
│   └── ApiResponse.php                 # Padronização respostas
├── Models/
│   └── Produto.php                     # Model com SoftDeletes
├── Repositories/
│   └── ProdutoRepository.php           # Acesso a dados
└── Services/
    └── ProdutoService.php              # Lógica de negócio
```

**Padrões implementados:**
- ✅ **Repository Pattern** - Acesso a dados
- ✅ **Service Layer** - Lógica de negócio
- ✅ **Form Request** - Validações
- ✅ **Response Pattern** - Padronização de respostas
- ✅ **SOLID Principles** - Código limpo e manutenível

### 🔌 Testando a API

#### **Opção 1: Postman (Recomendado)**
1. Importe os arquivos `.json` no Postman
2. Configure o ambiente "First Product Manager - Local"
3. Faça login e copie o token
4. Teste todos os endpoints

**Arquivos necessários:**
- `First_Product_Manager_API.postman_collection.json`
- `First_Product_Manager_Environment.postman_environment.json`
- `POSTMAN_SETUP.md` (instruções detalhadas)

#### **Opção 2: cURL**
```bash
# Login
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@teste.com","password":"password"}'

# Listar produtos
curl -H "Authorization: Bearer SEU_TOKEN" \
  http://localhost:8080/api/produtos
```

### Documentação da API

Consulte o arquivo `API_DOCUMENTATION.md` para:
- Lista completa de endpoints
- Exemplos de requisições e respostas
- Códigos de status HTTP
- Validações e tratamento de erros
- Estrutura padronizada de respostas

## Licença

Este projeto foi desenvolvido para fins de teste técnico.