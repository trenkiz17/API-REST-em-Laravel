# Terras • Cadastro rural

Painel responsivo e API REST para gerenciar propriedades rurais. Laravel 12, PHP 8.2+, SQLite e JavaScript puro. A interface funciona sem Node ou Vite.

## Executar localmente

Com Composer e PHP com PDO SQLite e extensões do Laravel habilitadas, execute na raiz de uma cópia nova.

```sh
composer install
php -r "copy('.env.example', '.env'); touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Acesse http://127.0.0.1:8000. Os três exemplos somam 170,25 ha. Pesquise por município, ordene por área e experimente criar, editar e excluir um registro. Os indicadores mostram o total geral.

**Uso local com dados fictícios.** Não há controle de acesso. Não exponha a API à internet nem use cadastros reais. Em um projeto existente, preserve o .env e faça backup antes de migrar. A migração original de propriedades foi corrigida. Confira `php artisan migrate:status` se ela já constar como executada.

## Contrato da API

Envie `Accept: application/json` e `Content-Type: application/json`. A rota base é `/api/propriedades`.

| Método | Caminho | Resultado |
|---|---|---|
| GET | /api/propriedades | 200 · lista por nome |
| GET | /api/propriedades/{id} | 200 · registro |
| POST | /api/propriedades | 201 · registro criado |
| PUT ou PATCH | /api/propriedades/{id} | 200 · atualização parcial |
| DELETE | /api/propriedades/{id} | 204 · sem corpo |

Exemplo de criação em uma base nova com o usuário de demonstração de ID 1.

```json
{"usuario_id":1,"nome":"Sítio Cedro","localizacao":"Belo Horizonte, MG","hectares":7.25,"tipo_solo":"Argiloso"}
```

O responsável deve existir em `users`. A área aceita até duas casas decimais entre 0 e 9999999999.99 e retorna como string decimal. Só o tipo de solo é opcional na criação. Erros de validação devolvem 422 e registros ausentes devolvem 404.

## Verificação

`php artisan test` usa SQLite em memória. Os testes exercitam as seis operações, relacionamentos, entradas inválidas, repetição da carga de exemplos e renderização do painel.
