# Technical Test — Full Stack Application

Aplicación full stack compuesta por un **backend** en Laravel (PHP) y un **frontend** en Vue.js 2, ambos orquestados con Docker.

## Stack Tecnológico

| Capa                  | Tecnología                |
| --------------------- | ------------------------- |
| **Backend**           | Laravel (PHP 8.x) + Nginx |
| **Base de datos**     | PostgreSQL 17             |
| **Administración DB** | pgAdmin 4                 |
| **Autenticación**     | Laravel Passport (OAuth2) |
| **Frontend**          | Vue.js 2 + BootstrapVue   |
| **Contenedores**      | Docker + Docker Compose   |

## Estructura del Proyecto

```
TechnicalTest/
├── BackTechnicalTest/     # API REST con Laravel
│   ├── src/               # Código fuente de Laravel
│   ├── docker/            # Dockerfiles (PHP, Nginx, Node)
│   ├── environments/      # Variables de entorno (.env, .env.docker, .env.postgres)
│   ├── docker-compose.yml
│   └── Makefile
├── FronTechnicallTest/    # SPA con Vue.js
│   ├── src/               # Código fuente de Vue.js
│   ├── docker/            # Dockerfile del frontend
│   ├── environments/      # Variables de entorno (.env, .env.docker)
│   ├── docker-compose.yml
│   └── Makefile
└── README.md
```

## Puertos por defecto

| Servicio      | Puerto |
| ------------- | ------ |
| Backend (API) | `8080` |
| pgAdmin       | `8081` |
| PostgreSQL    | `5432` |
| Frontend      | `3000` |

---

## Guía de Instalación — Paso a Paso

### Prerrequisitos

- Docker y Docker Compose instalados
- `make` disponible en tu terminal

---

### 1. Crear la red de Docker

Ambos servicios (backend y frontend) comparten una red externa llamada `net_dev`. Créala antes de levantar cualquier contenedor:

```bash
docker network create net_dev
```

---

### 2. Configurar y levantar el Backend

#### 2.1. Entrar al directorio del backend

```bash
cd BackTechnicalTest
```

#### 2.2. Configurar variables de entorno

Copia los archivos de ejemplo y ajústalos si es necesario:

```bash
cp environments/.env.docker.example environments/.env.docker
cp environments/.env.example environments/.env
cp environments/.env.postgres.example environments/.env.postgres
```

#### 2.3. Levantar los contenedores

```bash
make reload
```

Esto construye las imágenes y levanta los servicios: **PHP**, **Nginx**, **PostgreSQL** y **pgAdmin**.

---

### 3. Configurar la Base de Datos

#### 3.1. Acceder a pgAdmin

Abre tu navegador en [http://localhost:8081](http://localhost:8081) e inicia sesión con las credenciales definidas en `environments/.env.postgres`:

- **Email:** `admin@admin.gom`
- **Password:** `secret`

#### 3.2. Crear el servidor en pgAdmin

1. Click derecho en **Servers** → **Register** → **Server...**
2. En la pestaña **General**: pon un nombre (ej. `TechnicalTest`)
3. En la pestaña **Connection**:
   - **Host:** `postgresql_technicaltest_dev` (nombre del contenedor)
   - **Port:** `5432`
   - **Username:** `admin`
   - **Password:** `secret`
4. Click en **Save**

#### 3.3. Crear la base de datos

1. Click derecho sobre el servidor recién creado → **Create** → **Database...**
2. Nombre de la base de datos: `laravel`
3. Click en **Save**

---

### 4. Inicializar el Backend

Ejecuta los siguientes comandos en orden para instalar dependencias, optimizar, migrar las tablas y crear el cliente OAuth:

```bash
make exec-technicaltest_dev CMD="composer install"
```

```bash
make exec-technicaltest_dev CMD="php artisan optimize"
```

```bash
make exec-technicaltest_dev CMD="php artisan migrate"
```

```bash
make exec-technicaltest_dev CMD="php artisan passport:client --password"
```

> **Importante:** Al ejecutar el último comando (`passport:client --password`), se generarán un **Client ID** y un **Client Secret**. Copia ambos valores, ya que se necesitan para configurar el frontend.

---

### 5. Configurar y levantar el Frontend

#### 5.1. Entrar al directorio del frontend

```bash
cd ../FronTechnicallTest
```

#### 5.2. Configurar variables de entorno

Copia los archivos de ejemplo:

```bash
cp environments/.env.docker.example environments/.env.docker
cp environments/.env.example environments/.env
```

#### 5.3. Agregar las credenciales de Passport

Edita el archivo `environments/.env` y pega las credenciales obtenidas en el paso anterior:

```env
VUE_APP_API_URL=http://localhost:8080
VUE_APP_OAUTH_CLIENT_ID=<tu_client_id>
VUE_APP_OAUTH_CLIENT_SECRET=<tu_client_secret>
```

#### 5.4. Levantar el frontend

```bash
make reload
```

---

### 6. Acceder a la aplicación

| Servicio        | URL                                            |
| --------------- | ---------------------------------------------- |
| **Frontend**    | [http://localhost:3000](http://localhost:3000) |
| **API Backend** | [http://localhost:8080](http://localhost:8080) |
| **pgAdmin**     | [http://localhost:8081](http://localhost:8081) |
