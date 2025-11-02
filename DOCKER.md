# Guia de Uso do Docker Compose

Este projeto utiliza Docker Compose para rodar a aplicação Laravel com PostgreSQL 15+ e PostGIS.

## Pré-requisitos

- Docker instalado
- Docker Compose instalado

## Estrutura dos Serviços

O `docker-compose.yml` inclui os seguintes serviços:

- **app**: Aplicação Laravel com PHP 8.3-FPM
- **nginx**: Servidor web Nginx
- **db**: PostgreSQL 16 com PostGIS 3.4

## Como Usar

### 1. Configurar o arquivo .env

Certifique-se de que o arquivo `.env` está configurado com as seguintes variáveis de banco de dados:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=geosystem
DB_USERNAME=dev_user
DB_PASSWORD=dev
```

### 2. Construir e iniciar os containers

```bash
docker-compose up -d --build
```

### 3. Instalar dependências do Composer

```bash
docker-compose exec app composer install
```

### 4. Instalar dependências do NPM (se necessário)

```bash
docker-compose exec app npm install
```

### 5. Gerar chave da aplicação

```bash
docker-compose exec app php artisan key:generate
```

### 6. Executar migrações

```bash
docker-compose exec app php artisan migrate
```

### 7. Acessar a aplicação

A aplicação estará disponível em: http://localhost:8080

## Comandos Úteis

### Ver logs dos containers

```bash
docker-compose logs -f
```

### Executar comandos Artisan

```bash
docker-compose exec app php artisan [comando]
```

### Acessar o shell do container da aplicação

```bash
docker-compose exec app bash
```

### Parar os containers

```bash
docker-compose down
```

### Parar e remover volumes (limpar dados do banco)

```bash
docker-compose down -v
```

### Reconstruir os containers

```bash
docker-compose up -d --build --force-recreate
```

## Configurações do Banco de Dados

O PostgreSQL está configurado com:
- **Versão**: 16 com PostGIS 3.4
- **Porta**: 5432 (mapeada para o host)
- **Usuário**: dev_user
- **Senha**: dev
- **Banco**: geosystem

As extensões PostGIS são criadas automaticamente na inicialização do banco através do script em `docker/db/init-postgis.sql`.

## Notas

- O volume do banco de dados é persistente (`pgdata`), então os dados são mantidos mesmo após parar os containers
- Os arquivos da aplicação são montados como volumes para desenvolvimento
- Para produção, considere ajustar as configurações de segurança (senhas, permissões, etc.)

