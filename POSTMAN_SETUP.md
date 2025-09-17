# 🚀 Configuração do Postman - First Product Manager API

## 📥 Como Importar

### 1. Importar Coleção
1. Abra o Postman
2. Clique em **Import**
3. Selecione o arquivo `First_Product_Manager_API.postman_collection.json`
4. Clique em **Import**

### 2. Importar Ambiente
1. No Postman, clique em **Import**
2. Selecione o arquivo `First_Product_Manager_Environment.postman_environment.json`
3. Clique em **Import**
4. Selecione o ambiente **"First Product Manager - Local"** no canto superior direito

## 🔧 Configuração Inicial

### Variáveis de Ambiente
- **base_url**: `http://localhost:8080` (URL da API)
- **token**: Será preenchido automaticamente após login
- **user_email**: `admin@teste.com`
- **user_password**: `password`
- **product_id**: `1` (ID de exemplo para testes)

## 🧪 Como Testar a API

### Passo 1: Fazer Login
1. Vá para a pasta **"Autenticação"**
2. Execute a requisição **"Login"**
3. **IMPORTANTE**: Copie o token da resposta e cole na variável `token` do ambiente

### Passo 2: Testar Endpoints
Agora você pode testar todos os endpoints:
