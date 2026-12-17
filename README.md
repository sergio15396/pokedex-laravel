# Pokédex en Laravel

Pokédex de primera generación hecha con Laravel. Los 151 Pokémon se importan desde la [PokeAPI](https://pokeapi.co/) a la base de datos y se muestran con paginación, filtros por tipo y fase evolutiva, y búsqueda por nombre.

**Demo:** https://pokedex-laravel.onrender.com/pokemons

> La demo corre en el plan gratuito de Render: si lleva un rato sin visitas, la primera carga puede tardar unos 30-50 segundos.

## Funcionalidades

- **Listado paginado** de los 151 Pokémon con imagen, tipos, altura, peso, experiencia base y fase evolutiva.
- **Filtros** por fase evolutiva y por tipo, y **búsqueda** por nombre.
- **Importador desde la PokeAPI:** `php artisan app:import-pokemons --all` descarga los datos (y con `--images`, las imágenes) y calcula la fase evolutiva recorriendo la cadena evolutiva de cada especie.

## Tecnologías

Laravel 12 · PHP 8.2 · Livewire / Flux · Tailwind CSS · SQLite · PokeAPI

## Ejecutar en local

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

`database/database.sqlite` ya incluye los 151 Pokémon importados. Para volver a importarlos: `php artisan app:import-pokemons --all`.

Abre http://localhost:8000/pokemons.

## Despliegue

El repo incluye `Dockerfile` y `render.yaml`: en Render, **New → Blueprint** con este repositorio. El contenedor arranca con `docker/start.sh`, que prepara la clave, ejecuta las migraciones y sirve la app en el puerto que asigna Render.

## Autor

Sergio Reyes · [Portfolio](https://sergio15396.github.io/portfolio/) · [GitHub](https://github.com/sergio15396)
