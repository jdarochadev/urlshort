# URL Shortener - Laravel 11

Sistema de encurtamento de URLs desenvolvido em Laravel 11 com arquitetura sênior utilizando Repository Pattern, Service Layer e Dependency Injection.

## Requisitos

- PHP 8.2+
- Composer
- Redis Server
- SQLite ou outro banco de dados compatível

## Instalação

### 1. Clone o repositório

```bash
git clone <repository-url>
cd urlshort
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o ambiente

Copie o arquivo `.env.example` para `.env`:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

### 4. Configure o Redis

Certifique-se de que o Redis está rodando na sua máquina. No `.env`, verifique as configurações:

```env
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

### 5. Execute as migrations

```bash
php artisan migrate
```

### 6. Inicie o servidor

```bash
php artisan serve
```

A aplicação estará disponível em `http://localhost:8000`

## Uso

### Encurtar uma URL

**Endpoint:** `POST /api/shorten`

**Body (JSON):**
```json
{
  "long_url": "https://www.example.com/very/long/url/path"
}
```

**Resposta (201 Created):**
```json
{
  "short_url": "http://localhost:8000/a1B2c3",
  "long_url": "https://www.example.com/very/long/url/path"
}
```

**Exemplo com cURL:**
```bash
curl -X POST http://localhost:8000/api/shorten \
  -H "Content-Type: application/json" \
  -d '{"long_url": "https://www.example.com/very/long/url/path"}'
```

### Acessar URL encurtada

Simplesmente acesse a URL encurtada no navegador ou faça uma requisição GET:

```bash
curl -L http://localhost:8000/a1B2c3
```

O sistema redirecionará (HTTP 301) para a URL original.

## Arquitetura

### Estrutura de Diretórios

```
app/
├── Http/
│   ├── Controllers/
│   │   └── UrlController.php          # Controlador principal
│   ├── Requests/
│   │   └── ShortenUrlRequest.php      # Validação de entrada
│   └── Resources/
│       └── UrlResource.php            # Formatação de resposta JSON
├── Models/
│   └── Url.php                        # Model Eloquent
├── Repositories/
│   ├── Contracts/
│   │   └── UrlRepositoryInterface.php # Interface do repositório
│   └── Eloquent/
│       └── EloquentUrlRepository.php  # Implementação com cache
└── Services/
    ├── Base62Service.php              # Algoritmo de conversão Base62
    └── UrlShortenerService.php        # Lógica de negócio
```

### Componentes

#### 1. Repository Pattern
- **UrlRepositoryInterface**: Define o contrato de acesso aos dados
- **EloquentUrlRepository**: Implementação com Eloquent e cache Redis

#### 2. Service Layer
- **Base62Service**: Converte IDs numéricos para códigos Base62
- **UrlShortenerService**: Orquestra a lógica de encurtamento

#### 3. Dependency Injection
- Configurado no `AppServiceProvider`
- Permite fácil substituição de implementações

#### 4. Cache Strategy
- Utiliza Redis com `Cache::rememberForever()`
- Cache aplicado apenas na busca por código curto
- Chave de cache: `url_code_{code}`

## Testes

Execute os testes automatizados:

```bash
php artisan test
```

Para rodar com coverage:

```bash
php artisan test --coverage
```

## Seeders e Factories

Gere dados de exemplo:

```bash
php artisan db:seed
```

Ou use o factory diretamente no Tinker:

```bash
php artisan tinker
>>> Url::factory()->count(10)->create()
```

## Recursos Técnicos

- **Algoritmo**: Base62 (0-9, a-z, A-Z)
- **Cache**: Redis com armazenamento permanente
- **Validação**: URL válida, máximo 2048 caracteres
- **HTTP Status**: 201 Created (store), 301 Permanent (redirect)
- **Padrões**: Repository Pattern, Service Layer, Dependency Injection
- **Código**: Zero comentários, foco em código limpo e auto-explicativo

## Licença

MIT
