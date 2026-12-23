# Chicverse

Tienda de moda y red social en una sola aplicación web. Los usuarios publican contenido, y los likes que reciben se convierten en descuentos para la tienda.

Trabajo de fin de grado (TFG), desarrollado con Laravel y JavaScript.

## Funcionalidades

- **Red social:** publicaciones con imagen y vídeo, likes, comentarios, seguidores y búsqueda de usuarios.
- **Tienda:** catálogo por sexo y categoría, tallas con control de stock, carrito y pedidos.
- **Descuentos por likes:** se generan al alcanzar ciertos hitos y caducan a los 30 días. Una tarea diaria elimina los expirados.
- **Pago con tarjeta** mediante Stripe en modo de prueba.
- **Panel de administración** de usuarios, productos, pedidos, publicaciones y comentarios.

## Tecnologías

| Área | Herramientas |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10, Eloquent |
| Frontend | Blade, JavaScript, CSS |
| Base de datos | MySQL |
| Pagos | Stripe |

## Estructura

```text
app/Http/Controllers/       # Controladores web
app/Http/Controllers/Api/   # Controladores de la API
app/Models/                 # Modelos Eloquent
app/Console/Commands/       # Limpieza de descuentos expirados
database/migrations/        # Esquema de la base de datos
public/js/                  # Lógica de cliente por página
resources/views/            # Vistas Blade
```

## Puesta en marcha

Requiere PHP 8.1 o superior, Composer y MySQL.

```bash
git clone https://github.com/PabloRomanCalero/ChicverseTFG.git
cd ChicverseTFG
composer install
cp .env.example .env
php artisan key:generate
```

Crea una base de datos MySQL, ajusta las variables `DB_*` en `.env` y ejecuta:

```bash
php artisan migrate
php artisan serve
```

> El repositorio no incluye datos de ejemplo, así que el catálogo aparece vacío al principio.
