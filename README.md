# 🌍 Geosystem - Sistema de Gestão de Dados Georreferenciados

Sistema web desenvolvido com Laravel 12 e Filament 4 para gestão e visualização de dados georreferenciados, utilizando PostgreSQL com extensão PostGIS para armazenamento de dados espaciais e ArcGIS Maps SDK para visualização em mapas.

---

## 📑 Sumário

- [📋 Objetivo do Projeto](#-objetivo-do-projeto)
- [🏗️ Arquitetura e Tecnologias](#-arquitetura-e-tecnologias)
- [🚀 Instalação e Configuração](#-instalação-e-configuração)
  - [Pré-requisitos](#pré-requisitos)
  - [Instalação Local](#instalação-local)
  - [Instalação com Docker](#instalação-com-docker)
- [📚 Como Usar](#-como-usar)
  - [Painel Administrativo (`/painel`)](#painel-administrativo-painel)
  - [Visualização no Mapa (`/`)](#visualização-no-mapa-)
- [🔌 API Endpoints](#-api-endpoints)
- [🧩 Tomadas de Decisão](#-tomadas-de-decisão)
- [✅ Cobertura dos Objetivos](#-cobertura-dos-objetivos)
- [📁 Estrutura de Arquivos Principais](#-estrutura-de-arquivos-principais)
- [🧪 Testando Rapidamente](#-testando-rapidamente)
- [🔒 Segurança](#-segurança)
- [📝 Notas Adicionais](#-notas-adicionais)
- [🤝 Contribuindo](#-contribuindo)

---

## 📋 Objetivo do Projeto

Criar uma aplicação web com foco em gestão de dados georreferenciados e exibição em mapa, atendendo aos seguintes requisitos:

### Parte 1: Painel Administrativo
- **URL**: `/painel`
- **Segurança**: Proteção com autenticação por senha
- **Funcionalidades**: CRUD completo para gerenciamento de camadas geográficas

**Estrutura da Tabela `layers`**:
- `id`: Chave primária incremental
- `name`: String (máximo 100 caracteres)
- `geometry`: Campo georreferenciado PostGIS
  - Alimentado por upload de arquivo GeoJSON válido
  - Armazenado de forma indexada no banco de dados

### Parte 2: Mapa Interativo
- **URL**: `/` (rota raiz)
- **Biblioteca**: ArcGIS Maps SDK versão 4
- **Funcionalidade**: Exibição de todas as camadas cadastradas

---

## 🏗️ Arquitetura e Tecnologias

### Backend
- **Framework**: Laravel 12
- **Painel Admin**: Filament 4
- **Banco de Dados**: PostgreSQL com extensão PostGIS
- **PHP**: ^8.3

### Frontend
- **Mapas**: ArcGIS Maps SDK for JavaScript 4.30
- **Estilos**: Tailwind CSS
- **Build**: Vite

### Infraestrutura
- **Containerização**: Docker Compose
- **Servidor Web**: Nginx
- **Banco**: PostgreSQL 15+ com PostGIS

---

## 🚀 Instalação e Configuração

### Pré-requisitos
- PHP 8.2+
- Composer
- Node.js 18+
- PostgreSQL 15+ com PostGIS
- Docker e Docker Compose (opcional)

### Instalação Local

1. **Clone o repositório**
   ```bash
   git clone <url-do-repositorio>
   cd geosystem
   ```

2. **Instale as dependências**
   ```bash
   composer install
   npm install
   ```

3. **Configure o ambiente**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure o banco de dados**
   
   Edite o arquivo `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=geosystem
   DB_USERNAME=seu_usuario
   DB_PASSWORD=sua_senha
   ```

   No PostgreSQL, habilite a extensão PostGIS:
   ```sql
   CREATE EXTENSION IF NOT EXISTS postgis;
   CREATE EXTENSION IF NOT EXISTS postgis_topology;
   ```

5. **Execute as migrações**
   ```bash
   php artisan migrate
   ```

6. **Crie o primeiro usuário admin**
   ```bash
   php artisan make:filament-user
   ```

7. **Compile os assets**
   ```bash
   npm run build
   ```

8. **Inicie o servidor**
   ```bash
   php artisan serve
   ```

   A aplicação estará disponível em `http://localhost:8000`

### Instalação com Docker

O projeto inclui `docker-compose.yml` configurado para subir a aplicação completa:

1. **Construa e suba os containers**
   ```bash
   docker compose up -d --build
   ```

2. **Execute as migrações**
   ```bash
   docker compose exec app php artisan migrate
   ```

3. **Crie o usuário admin**
   ```bash
   docker compose exec app php artisan make:filament-user
   ```

4. **Acesse a aplicação**
   - **URL**: http://localhost:8000
   - **Banco**: localhost:5432
   - **Credenciais**: `geosystem/geosystem`

Para ver logs:
```bash
docker compose logs -f app
docker compose logs -f db
```

Para parar os serviços:
```bash
docker compose down
```

---

## 📚 Como Usar

### Painel Administrativo (`/painel`)

1. Acesse `/painel` e faça login com suas credenciais
2. Navegue até **"Camadas"** no menu lateral
3. Clique em **"Novo"** para criar uma camada
4. Preencha:
   - **Nome**: Nome da camada (máximo 100 caracteres)
   - **Arquivo GeoJSON**: Envie um arquivo `.geojson` válido
5. Salve a camada
6. Edite ou delete camadas existentes conforme necessário

### Visualização no Mapa (`/`)

1. Acesse a página inicial `/`
2. O mapa será carregado automaticamente com:
   - Todas as camadas cadastradas
   - Zoom automático para a extensão dos dados
   - Popup informativo ao clicar nas geometrias

---

## 🔌 API Endpoints

### Listar todas as camadas
```
GET /api/layers
```
Retorna lista de camadas com ID, nome e URL do GeoJSON:
```json
{
  "layers": [
    {
      "id": 1,
      "name": "Minha Camada",
      "geojson_url": "http://localhost:8000/api/layers/1.geojson"
    }
  ]
}
```

### Obter GeoJSON de uma camada
```
GET /api/layers/{id}.geojson
```
Retorna FeatureCollection com a geometria:
```json
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "properties": {
        "id": 1,
        "name": "Minha Camada"
      },
      "geometry": { ... }
    }
  ]
}
```

### Coleção completa
```
GET /api/layers.geojson
```
Retorna FeatureCollection com todas as camadas.

---

## 🧩 Tomadas de Decisão

### 1. **Escolha do Filament**

**Por que Filament?**
- **Produtividade**: Geração rápida de CRUDs administrativos
- **Autenticação embutida**: Sistema de login pronto e seguro
- **Interface moderna**: UI responsiva e intuitiva sem desenvolvimento customizado
- **Integração Laravel**: Framework oficial para painéis admin Laravel
- **Extensibilidade**: Fácil customização quando necessário

### 2. **GeoJsonCast - Conversão Eloquent**

**Problema**: Converter entre GeoJSON (usado pela API/frontend) e geometry PostGIS (banco).

**Solução**: Cast customizado `App\Casts\GeoJsonCast`:

```php
protected $casts = [
    'geometry' => GeoJsonCast::class,
];
```

**Como funciona**:
- **`get()`**: Converte geometry PostGIS → GeoJSON via `ST_AsGeoJSON()`
- **`set()`**: Converte GeoJSON → geometry PostGIS via `ST_GeomFromGeoJSON()` + `ST_SetSRID(4326)`

**Benefícios**:
- Abstração transparente da complexidade espacial
- Reutilizável em qualquer modelo com dados PostGIS
- Sem necessidade de queries raw no código de negócio
- SRID 4326 (WGS84) garantido automaticamente

### 3. **HandlesGeoJsonUpload - Trait para Upload**

**Problema**: Processar upload de arquivo GeoJSON e persistir no campo geometry.

**Solução**: Trait `App\Support\Concerns\HandlesGeoJsonUpload`:

```php
use HandlesGeoJsonUpload;

protected function afterCreate(): void {
    $this->processGeoJsonUpload($this->record, $this->data['geojson_upload']);
}
```

**Como funciona**:
1. Lê o arquivo uploadado (Filament armazena temporariamente)
2. Realiza o Parse do JSON
3. Extrai geometria de Feature, FeatureCollection ou Geometry raw
4. Combina múltiplos polygons em MultiPolygon quando necessário
5. Persiste via cast
6. Limpa arquivos temporários

**Fluxo de dados**:
```
Arquivo .geojson → Filament (disk:local/temp) → parse JSON
→ extract geometry → Layer->geometry (GeoJsonCast) 
→ PostGIS ST_GeomFromGeoJSON → SRID 4326
```

**Benefícios**:
- Separação de responsabilidades
- Testável independentemente
- Reutilizável em Create/Edit
- Logging de erros para debug

### 4. **PostGIS para Armazenamento Espacial**

**Por que PostGIS?**
- **Padrão**: Extensão mais utilizada para dados espaciais
- **Performance**: Índices GiST para consultas geográficas rápidas
- **Funções nativas**: Validação, transformação, análise espacial
- **Integração**: Laravel suporta PostGIS via migrations
- **Confiabilidade**: Projeto maduro e ativamente mantido

**Indexação**:
```php
$table->geometry('geometry')->nullable();
$table->spatialIndex('geometry');
```

GiST (Generalized Search Tree) otimiza queries por proximidade, interseção, etc.

### 5. **ArcGIS Maps SDK para Visualização**

**Por que ArcGIS?**
- **Versão**: 4.30
- **Renderização**: Alta performance para grandes volumes
- **GeoJSONLayer**: Suporte nativo a GeoJSON
- **Comunidade**: Documentação e exemplos abundantes
- **Features**: Popups, zoom automático, basemaps, etc.

**Implementação**:
- Carregamento via CDN (sem build)
- Fetch assíncrono das camadas
- Zoom automático para extent combinado
- Popups informativos

---

## ✅ Cobertura dos Objetivos

| Requisito | Status | Implementação |
|-----------|--------|---------------|
| Painel admin em `/painel` | ✅ | Filament 4 |
| Proteção por senha | ✅ | Autenticação Filament |
| CRUD de camadas | ✅ | LayerResource (Filament) |
| Tabela `layers` | ✅ | Migration com geometry + index |
| Upload GeoJSON | ✅ | HandlesGeoJsonUpload trait |
| PostgreSQL com PostGIS | ✅ | Docker + migration extension |
| Mapa em `/` | ✅ | ArcGIS v4.30 |
| Carregar todas as camadas | ✅ | API + GeoJSONLayer |
| SRID 4326 | ✅ | GeoJsonCast |

---

## 📁 Estrutura de Arquivos Principais

```
app/
├── Casts/
│   └── GeoJsonCast.php                    # Conversão GeoJSON ↔ PostGIS
├── Filament/
│   └── Resources/
│       └── Layers/
│           ├── LayerResource.php          # Recurso Filament
│           ├── Pages/
│           │   ├── CreateLayer.php        # Upload após create
│           │   ├── EditLayer.php          # Upload após edit
│           │   └── ListLayers.php         # Listagem
│           ├── Schemas/
│           │   └── LayerForm.php          # Formulário de upload
│           └── Tables/
│               └── LayersTable.php        # Tabela listagem
├── Http/
│   └── Controllers/
│       └── LayerGeoController.php         # API GeoJSON
├── Models/
│   └── Layer.php                          # Model com cast
└── Support/
    └── Concerns/
        └── HandlesGeoJsonUpload.php       # Trait de upload

database/
└── migrations/
    ├── 2025_10_29_000000_enable_postgis_extension.php
    └── 2025_10_29_000001_create_layers_table.php

resources/
└── views/
    └── welcome.blade.php                  # Mapa ArcGIS

routes/
└── api.php                                # Endpoints GeoJSON
```

---

## 🧪 Testando Rapidamente

1. **Inicie a aplicação**:
   ```bash
   php artisan serve
   ```

2. **Crie uma camada**:
   - Acesse `/painel`
   - Faça login
   - Crie uma camada com arquivo GeoJSON

3. **Visualize no mapa**:
   - Acesse `/`
   - Verifique se a geometria aparece
   - Clique para ver popup

### Exemplo de GeoJSON para teste

Crie um arquivo `test.geojson`:

```json
{
  "type": "Feature",
  "properties": {},
  "geometry": {
    "type": "Polygon",
    "coordinates": [[
      [-47.1, -23.1],
      [-47.1, -23.0],
      [-47.0, -23.0],
      [-47.0, -23.1],
      [-47.1, -23.1]
    ]]
  }
}
```

---

## 🔒 Segurança

- Autenticação via Filament (bcrypt)
- Proteção CSRF em todas as rotas
- SQL injection prevenido via Eloquent
- Validação de arquivos (extensão `.geojson`)
- Sanitização de queries PostGIS

---

## 📝 Notas Adicionais

### Extensões PostGIS Instaladas

```sql
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS postgis_topology;
```

### SRID Padrão

Todas as geometrias são armazenadas em **SRID 4326** (WGS84 - lat/lon), padrão web.

### Basemap Padrão

O mapa utiliza o basemap **"streets-vector"** da Esri e visualização inicial centrada no Brasil.

### Limitações Conhecidas

- Upload de arquivos muito grandes pode ser lento, pode ser implementado chunking e processamento por jobs (assíncrono) se necessário
- Não há validação de geometria antes do insert PostGIS
- Popup exibe apenas ID e nome da camada, pode ser extendido novos campos, por exemplo, país, descrições, etc

---

## 🤝 Contribuindo

Para melhorias:
1. Fork o repositório
2. Crie uma branch: `git checkout -b feature/nova-funcionalidade`
3. Commit: `git commit -m 'Adiciona nova funcionalidade'`
4. Push: `git push origin feature/nova-funcionalidade`
5. Abra um Pull Request

---

**Desenvolvido com ❤️ usando Laravel, Filament e PostGIS**
