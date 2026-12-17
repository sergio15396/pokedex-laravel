# Pokédex en Laravel

Gestión de los Pokémon de primera generación con Laravel: listado con filtros, búsqueda y CRUD completo (altas, ediciones y bajas) para usuarios registrados. Los datos se importan desde la [PokeAPI](https://pokeapi.co/).

**Demo:** https://laravel-cloud-prova-main-bz79it.laravel.cloud/pokemons

> Para probar el CRUD, inicia sesión con **demo@pokedex.test** / **demo1234**. Cada noche se reimportan los 151 Pokémon originales, así que puedes editar y borrar sin miedo.

## Funcionalidades

- **Listado público** paginado con filtros por fase evolutiva y por tipo, y búsqueda por nombre.
- **CRUD para usuarios autenticados:** añadir, editar y eliminar Pokémon con validación de formulario (número único, URL de imagen, tipos válidos, fase evolutiva 1–3).
- **Importador desde la PokeAPI:** `php artisan app:import-pokemons --all` trae los 151 Pokémon con tipos, medidas, experiencia base y fase evolutiva (calculada recorriendo la cadena evolutiva). Con `--images` guarda además las imágenes en la base de datos.
- **Autenticación** con Laravel Fortify y Livewire (registro, recuperación de contraseña y doble factor).

## Tecnologías

Laravel 12 · PHP 8.2 · Livewire / Volt / Flux · Fortify · Tailwind CSS · SQLite / MySQL · PHPUnit

## Ejecutar en local

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed            # crea las tablas y la cuenta de demostración
php artisan app:import-pokemons --all # importa los 151 Pokémon (o usa la base SQLite incluida)
php artisan serve
```

Abre http://localhost:8000/pokemons.

## Tests

```bash
php artisan test
```

`tests/Feature/PokemonCrudTest.php` cubre el listado, la búsqueda, la protección de las rutas para invitados y el alta, edición, validación y borrado.

## Despliegue en Laravel Cloud

1. Conecta este repositorio a la aplicación (rama `main`) y añade una base de datos.
2. **Build commands:** `composer install --no-dev --optimize-autoloader` y `npm ci && npm run build`.
3. **Deploy commands:** `php artisan migrate --force`, `php artisan db:seed --force` y, la primera vez, `php artisan app:import-pokemons --all`.
4. Activa el **Scheduler** en el entorno para que se ejecute la reimportación nocturna definida en `routes/console.php`.

## Autor

Sergio Reyes · [Portfolio](https://sergio15396.github.io/portfolio/) · [GitHub](https://github.com/sergio15396)
