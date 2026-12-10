# TaskFlow API

Api rest desenvolvida em php/laravel para gerenciar projetos e tarefas, similar ao Trello



## Tecnologias Usadas

- PHP e Laravel 13 (Eloquent ORM)
- SQLite (banco padrão, sem necessidade de instalar nada além do PHP)
- Composer

## Modelagem

- users: usuários
- projects: pertencem em um usuário (`user_id`)
- tasks: pertencem em um projeto (`project_id`), com `status`, `priority` e `due_date`
- categories: etiquetas reutilizáveis
- category_task: tabela pivô que liga tarefas e categorias (relação muitos para muitos)

## Decisão Importante do Projeto
- O diagrama mostra uma coluna category em tasks, mas a tarefa descreve uma tabela pivô que vincula várias categorias, acabei por seguir a tarefa em vez do diagrama
- 
Regras de negócio:

- Ao apagar um usuário, seus projetos são apagados (cascade).
- Ao apagar um projeto, suas tarefas são apagadas (cascade).
- Ao apagar uma tarefa ou categoria, os vínculos na tabela pivô são apagados.
- `status` aceita: `pendente` (padrão), `em_andamento`, `concluida`.
- `priority` aceita: `baixa`, `media` (padrão), `alta`.

## Como rodar (sem docker)

Requisitos: php (versão exigida pelo `composer.json`), Composer e Git.

```bash
git clone https://github.com/ordepcpu/taskflow-api.git
cd taskflow-api

composer install

cp .env.example .env          # no Windows (cmd): copy .env.example .env
php artisan key:generate

# para criar arquivo no banco SQLite
touch database/database.sqlite   # no Windows (cmd): type nul > database\database.sqlite

php artisan migrate
php artisan serve
```

A API fica disponível em `http://127.0.0.1:8000/api`.

### Criar um usuário de teste

Como a API não tem cadastro de usuários, dá pra criar um pelo tinker:

```bash
php artisan tinker
```

```php
App\Models\User::factory()->create();
```

O usuário criado terá `id` 1 (se for o primeiro) e pode ser usado como `user_id` ao criar projetos.

## Endpoints

Base: `/api`. Envie e receba JSON (`Content-Type: application/json` e `Accept: application/json`).

| Método | Rota | Descrição |
|---|---|---|
| GET | `/projects` | Lista projetos |
| POST | `/projects` | Cria projeto |
| GET | `/projects/{id}` | Mostra um projeto com suas tarefas |
| PUT/PATCH | `/projects/{id}` | Atualiza projeto |
| DELETE | `/projects/{id}` | Apaga projeto |
| GET | `/tasks` | Lista tarefas com categorias |
| POST | `/tasks` | Cria tarefa |
| GET | `/tasks/{id}` | Mostra uma tarefa com categorias |
| PUT/PATCH | `/tasks/{id}` | Atualiza tarefa |
| DELETE | `/tasks/{id}` | Apaga tarefa |
| GET | `/categories` | Lista categorias |
| POST | `/categories` | Cria categoria |
| GET | `/categories/{id}` | Mostra uma categoria |
| PUT/PATCH | `/categories/{id}` | Atualiza categoria |
| DELETE | `/categories/{id}` | Apaga categoria |

### Validações

**Projeto**
- `user_id`: obrigatório na criação, deve existir em `users`
- `title`: obrigatório, texto, até 255 caracteres
- `description`: opcional

**Tarefa**
- `project_id`: obrigatório na criação, deve existir em `projects`
- `title`: obrigatório, texto, até 255 caracteres
- `description`: opcional
- `status`: opcional, um de `pendente`, `em_andamento`, `concluida`
- `priority`: opcional, um de `baixa`, `media`, `alta`
- `due_date`: opcional, data válida
- `category_ids`: opcional, lista de ids de categorias existentes

**Categoria**
- `description`: obrigatório, texto, até 255 caracteres

Dados inválidos retornam erro **422** com a descrição do problema.

## Exemplos (curl)

Criar um projeto:

```bash
curl -X POST http://127.0.0.1:8000/api/projects \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"user_id":1,"title":"Meu projeto","description":"Primeiro projeto"}'
```

Criar uma categoria:

```bash
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"description":"estudo"}'
```

Criar uma tarefa com categoria:

```bash
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"project_id":1,"title":"Minha tarefa","priority":"alta","status":"em_andamento","due_date":"2026-12-31 18:00:00","category_ids":[1]}'
```

Listar tarefas:

```bash
curl http://127.0.0.1:8000/api/tasks -H "Accept: application/json"
```

> No `cmd` do Windows, as aspas do JSON precisam ser escapadas (`\"`) e o comando deve ficar em uma linha só. Alternativamente, use o Postman ou o Insomnia.

## Autenticação

Ainda não implementada (vou analisar).

## Autor

GitHub: [ordepcpu](https://github.com/ordepcpu)
