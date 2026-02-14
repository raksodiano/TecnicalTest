# Respuestas - Evaluación Técnica Laravel + Vue.js

## 1. BACKEND - Laravel & PHP

### 1.1 Autenticación en APIs

**Diferencias clave:**

OAuth 2.0 (Passport) es un framework de autorización completo con múltiples flujos (authorization code, client credentials, password grant). Maneja tokens de acceso, refresh tokens y scopes. JWT es solo un formato de token autofirmado que contiene claims codificados.

**Escenarios de uso:**

- OAuth 2.0: aplicaciones de terceros, SSO, múltiples clientes, delegación de autorización
- JWT: APIs internas, microservicios, SPAs simples, autenticación stateless

**Ventajas y desventajas:**

OAuth 2.0:

- Ventajas: estándar robusto, revocación nativa, refresh tokens, gestión de scopes
- Desventajas: mayor complejidad, más overhead, requiere almacenamiento

JWT:

- Ventajas: stateless, simple, portable, menor overhead
- Desventajas: difícil revocación, tamaño mayor si tiene muchos claims, requiere manejo manual de refresh

---

### 1.2 Relaciones en Eloquent ORM

**belongsTo**: Relación inversa de uno a muchos. El modelo actual tiene la FK.

```php
class Post extends Model {
    public function user() {
        return $this->belongsTo(User::class);
    }
}
```

**hasMany**: Relación uno a muchos. El modelo relacionado tiene la FK.

```php
class User extends Model {
    public function posts() {
        return $this->hasMany(Post::class);
    }
}
```

**belongsToMany**: Relación muchos a muchos. Usa tabla pivote.

```php
class User extends Model {
    public function roles() {
        return $this->belongsToMany(Role::class);
    }
}
```

**Ejemplo usuarios/roles/permisos:**

```
users (id, name)
  hasMany -> posts
  belongsToMany -> roles

posts (id, user_id, title)
  belongsTo -> user

roles (id, name)
  belongsToMany -> users
  belongsToMany -> permissions

permissions (id, name)
  belongsToMany -> roles

role_user (user_id, role_id)
permission_role (role_id, permission_id)
```

---

### 1.3 Problema: N+1 Queries

**Definición**: Ejecutar 1 query inicial + N queries adicionales para relaciones, generando N+1 queries totales.

**Ejemplo:**

```php
$posts = Post::all();

foreach ($posts as $post) {
    echo $post->user->name;
}
```

Ejecuta: 1 query para posts + N queries (una por cada post) para obtener usuarios.

**Soluciones:**

Eager loading con `with()`:

```php
$posts = Post::with('user')->get();
```

Lazy eager loading con `load()`:

```php
$posts = Post::all();
$posts->load('user');
```

Múltiples relaciones:

```php
$posts = Post::with(['user', 'category', 'tags'])->get();
```

---

### 1.4 Middleware en Laravel

**Concepto**: Filtros HTTP que procesan requests antes de llegar al controlador o responses antes de enviarse al cliente.

**Ejemplos:**

1. Verificar API Token:

```php
class VerifyApiToken {
    public function handle($request, Closure $next) {
        if (!$request->header('X-API-Token')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return $next($request);
    }
}
```

2. Logging de actividad:

```php
class LogActivity {
    public function handle($request, Closure $next) {
        Log::info('Request: ' . $request->path());
        return $next($request);
    }
}
```

**Registro en Kernel.php:**

Global:

```php
protected $middleware = [
    \App\Http\Middleware\LogActivity::class,
];
```

Route:

```php
protected $routeMiddleware = [
    'api.token' => \App\Http\Middleware\VerifyApiToken::class,
];
```

Uso:

```php
Route::middleware('api.token')->group(function () {
    Route::get('/posts', [PostController::class, 'index']);
});
```

---

## 2. FRONTEND - Vue.js 2.6

### 2.1 Props vs Data vs Computed

**props**: Datos recibidos del componente padre. Solo lectura.

```javascript
props: ['title', 'userId'],

```

Uso: pasar configuración o datos al hijo.

**data**: Estado interno reactivo del componente.

```javascript
data() {
    return {
        count: 0,
        isActive: false
    }
}
```

Uso: estado mutable del componente.

**computed**: Propiedades derivadas con caché basado en dependencias reactivas.

```javascript
computed: {
    fullName() {
        return `${this.firstName} ${this.lastName}`;
    }
}
```

Uso: valores calculados que dependen de otros datos.

---

### 2.2 Two-Way Binding

**Funcionamiento de v-model:**

Es la combinación de la directiva de enlace de atributos `:value` y el evento `@input`:

```html
<input v-model="message" />
```

Equivale a:

```html
<input :value="message" @input="message = $event.target.value" />
```

**Implementación en componente personalizado:**

```javascript
Vue.component("custom-input", {
  props: ["value"],
  template: `
        <input
            :value="value"
            @input="$emit('input', $event.target.value)"
        >
    `,
});
```

Uso:

```html
<custom-input v-model="text"></custom-input>
```

Alternativa con model option:

```javascript
model: {
    prop: 'checked',
    event: 'change'
},
props: ['checked']
```

---

### 2.3 Ciclo de Vida Vue

**Orden de ejecución:**

1. beforeCreate: instancia inicializada, sin data/computed
2. created: data/computed disponibles, sin DOM
3. beforeMount: template compilado, sin renderizar
4. mounted: DOM renderizado y disponible
5. beforeUpdate: data cambió, DOM no actualizado
6. updated: DOM actualizado
7. beforeDestroy: antes de destruir
8. destroyed: componente destruido

**Llamadas HTTP:**

Usar `created` o `mounted`:

- `created`: acceso a data reactiva, más temprano, sin DOM
- `mounted`: DOM disponible si necesitas manipularlo

```javascript
created() {
    axios.get('/api/posts').then(response => {
        this.posts = response.data;
    });
}
```

Preferir `created` para inicializar datos sin dependencia del DOM.

---

## 3. BASES DE DATOS

### 3.1 Normalización

**Concepto**: Proceso de organizar datos para reducir redundancia y mejorar integridad.

**Formas normales:**

**1NF**: Valores atómicos, sin grupos repetidos, PK definida.

Antes:

```
| id | nombre | teléfonos          |
|----|--------|--------------------|
| 1  | Juan   | 123-456, 789-012   |
```

Después:

```
| id | nombre | teléfono |
|----|--------|----------|
| 1  | Juan   | 123-456  |
| 1  | Juan   | 789-012  |
```

**2NF**: 1NF + todos los atributos dependen completamente de la PK (no dependencias parciales).

**3NF**: 2NF + sin dependencias transitivas (atributos no clave dependen solo de la PK).

**Importancia**: Elimina redundancia, previene anomalías de inserción/actualización/eliminación, mantiene consistencia.

---

### 3.2 Índices

**Definición**: Estructura de datos que mejora la velocidad de búsqueda en tablas.

**Mejora de performance**: Acelera SELECT, WHERE, JOIN y ORDER BY creando punteros ordenados a los datos.

```sql
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_posts_user_category ON posts(user_id, category_id);
```

**Desventajas:**

- Ocupan espacio adicional en disco
- Ralentizan INSERT, UPDATE, DELETE (el índice debe actualizarse)
- Mantenimiento adicional
- Demasiados índices pueden degradar performance

**Balance**: Indexar columnas usadas en WHERE, JOIN, ORDER BY frecuentemente.

---

## 4. DEBUGGING Y PERFORMANCE

### 4.1 Escenario Backend

**Problema**: `category_id` puede ser null o inválido. Al intentar acceder `$post->category->getName()`, si category es null, falla.

**Debug:**

1. Verificar valor de `category_id` en request
2. Comprobar si existe categoría en DB
3. Revisar validación de request

**Soluciones:**

Validación previa:

```php
$request->validate([
    'title' => 'required',
    'content' => 'required',
    'category_id' => 'required|exists:categories,id',
]);
```

Null-safe operator (PHP 8+):

```php
return response()->json([
    'message' => 'Post created',
    'category' => $post->category?->getName(),
]);
```

Verificación explícita:

```php
$categoryName = $post->category ? $post->category->getName() : null;
```

---

### 4.2 Escenario Frontend

**Error**: `concat` agrega elementos al array existente en lugar de reemplazarlos, causando duplicación en paginación normal.

**Solución para paginación normal:**

```javascript
methods: {
    fetchPosts() {
        axios.get(`/api/posts?page=${this.currentPage}`).then(response => {
            this.posts = response.data.data;
            this.currentPage++;
        });
    }
}
```

**Nota**: Usar `concat` solo para infinite scroll donde se quiere acumular items.

---

### 4.3 Escenario de Performance

**Problema**: N+1 queries. Al paginar posts sin eager loading, por cada post se ejecuta query adicional para obtener user y category.

**Optimización:**

```php
$posts = Post::with(['user', 'category'])->paginate(10);
```

**Mejoras adicionales:**

Índices en foreign keys:

```php
Schema::table('posts', function (Blueprint $table) {
    $table->index('user_id');
    $table->index('category_id');
});
```

Caché para datos estáticos:

```php
$posts = Cache::remember('posts.page.' . $page, 3600, function () {
    return Post::with(['user', 'category'])->paginate(10);
});
```

Select específico si no necesitas todos los campos:

```php
Post::with(['user:id,name', 'category:id,name'])->paginate(10);
```
