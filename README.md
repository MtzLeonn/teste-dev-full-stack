# 🚀 Sistema Laravel + Vue

Sistema completo com **backend em Laravel** e **frontend em Vue 3 + Vuetify**, utilizando **Docker** para ambiente de desenvolvimento.

---

## 📦 Tecnologias

- 🐘 PHP (Laravel)
- ⚡ Vue 3 + Vite
- 🎨 Vuetify
- 🗄️ MySQL / SQLite
- 🐳 Docker + Docker Compose

---

## ⚙️ Pré-requisitos

Antes de começar, certifique-se de ter instalado:

- Docker
- Docker Compose
- Node.js _(caso rode o frontend fora do container)_
- Composer _(caso rode o Laravel fora do container)_

---

## 🐳 1. Subir o projeto com Docker

```bash
docker-compose up -d
```

---

## 🔧 2. Backend (Laravel)

### 📌 2.1 Acessar o container

```bash
docker exec -it nome_do_container bash
```

---

### 📌 2.2 Instalar dependências

```bash
composer install
```

---

### 📌 2.3 Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

---

### 📌 2.4 Rodar migrations

```bash
php artisan migrate
```

---

## 💻 3. Frontend (Vue)

### 📌 3.1 Acessar a pasta

```bash
cd frontend
```

---

### 📌 3.2 Instalar dependências

```bash
npm install
```

---

### 📌 3.3 Rodar o projeto

```bash
npm run dev
```

---

### 🌐 3.4 Acessar no navegador

```
http://localhost:5173
```

---

## 📡 4. Rotas principais (API)

| Método | Rota                   | Descrição               |
| ------ | ---------------------- | ----------------------- |
| POST   | `/login`               | Autenticação de usuário |
| GET    | `/users`               | Listar usuários         |
| GET    | `/users/{id}/products` | Produtos de um usuário  |
| GET    | `/relatorio-sql`       | Relatório agregado      |

---

## 📊 5. Relatório SQL

### Endpoint

```
GET /api/relatorio-sql
```

### Retorno

- 📌 Lista de usuários
- 📦 Total de produtos
- 💰 Média de preço dos produtos

---

## ✅ Funcionalidades

- ✔ CRUD completo de usuários
- ✔ CRUD de produtos
- ✔ Relacionamento 1:N (Usuário → Produtos)
- ✔ Interface com Vuetify
- ✔ API REST com respostas em JSON
- ✔ Validações no backend

---

## 🐳 Observações

- Certifique-se de que as portas não estão em uso
- Caso altere o `.env`, reinicie os containers:

```bash
docker-compose down
docker-compose up -d
```

---

## 🚀 Melhorias futuras

- 🔐 Autenticação com JWT / Sanctum
- 📊 Dashboard com gráficos
- 🔍 Filtros e busca avançada
- 📱 Responsividade aprimorada
- 🧪 Testes automatizados

---
