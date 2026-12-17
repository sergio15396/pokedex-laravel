<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Pokemon[] $pokemons */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex · Laravel</title>
    <meta name="description" content="Pokédex hecha con Laravel: listado con filtros por tipo y evolución, y búsqueda por nombre. Datos de la PokeAPI.">
    <link rel="icon" href="/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b1020; }
    </style>
</head>
<body class="text-white">
<div class="max-w-7xl mx-auto px-4 py-8">
    <header class="flex items-center justify-center mb-10">
        <h1>
            <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/International_Pok%C3%A9mon_logo.svg" alt="Pokédex" class="h-32 sm:h-48 w-auto">
        </h1>
    </header>

    <?php $baseUrl = route('pokemons.index'); $q = request()->query(); ?>
    <?php $link = function (array $changes) use ($baseUrl, $q) {
        $query = array_merge($q, $changes);
        unset($query['page']); // Reinicia la paginación al cambiar filtros
        foreach ($query as $k => $v) { if ($v === null) unset($query[$k]); }
        $qs = http_build_query($query);
        return $qs ? $baseUrl.'?'.$qs : $baseUrl;
    }; ?>
    <?php $types = ['fire' => 'Fuego', 'water' => 'Agua', 'grass' => 'Planta', 'electric' => 'Eléctrico', 'dragon' => 'Dragón', 'fairy' => 'Hada', 'normal' => 'Normal']; ?>


    <div class="mb-6 flex flex-wrap items-center gap-3">
        <form method="GET" action="<?= e($baseUrl) ?>" class="flex items-center gap-2" role="search">
            <?php foreach (['evolution', 'type'] as $keep): if (request()->filled($keep)): ?>
                <input type="hidden" name="<?= $keep ?>" value="<?= e(request($keep)) ?>">
            <?php endif; endforeach; ?>
            <label for="q" class="sr-only">Buscar por nombre</label>
            <input id="q" name="q" type="search" value="<?= e(request('q')) ?>" placeholder="Buscar por nombre…"
                   class="w-48 rounded bg-white/10 px-3 py-1.5 text-sm placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button class="rounded bg-white/10 px-3 py-1.5 text-sm hover:bg-white/20">Buscar</button>
        </form>

    </div>

    <nav aria-label="Filtros" class="mb-8 flex flex-wrap items-center gap-x-6 gap-y-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-white/60 text-sm">Evolución:</span>
            <a class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-sm <?= request()->has('evolution') ? '' : 'ring-1 ring-white/40' ?>" href="<?= e($link(['evolution' => null])) ?>">Todas</a>
            <?php foreach ([1, 2, 3] as $stage): ?>
                <a class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-sm <?= request('evolution') === (string) $stage ? 'ring-1 ring-white/40' : '' ?>" href="<?= e($link(['evolution' => $stage])) ?>"><?= $stage ?></a>
            <?php endforeach; ?>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-white/60 text-sm">Tipo:</span>
            <a class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-sm <?= request()->has('type') ? '' : 'ring-1 ring-white/40' ?>" href="<?= e($link(['type' => null])) ?>">Todos</a>
            <?php foreach ($types as $type => $label): ?>
                <a class="px-2 py-1 rounded bg-white/10 hover:bg-white/20 text-sm <?= request('type') === $type ? 'ring-1 ring-white/40' : '' ?>" href="<?= e($link(['type' => $type])) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a href="<?= e($baseUrl) ?>" class="px-2 py-1 rounded bg-blue-600 hover:bg-blue-500 text-sm">Quitar filtros</a>
        </div>
    </nav>

    <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($pokemons as $pokemon): ?>
            <li class="bg-white/5 rounded-lg p-4 border border-white/10">
                <div class="mb-3">
                    <h2 class="font-semibold capitalize">#<?= e($pokemon->api_id) ?> · <?= e($pokemon->name) ?></h2>
                    <div class="text-xs text-white/60 capitalize">
                        <?php if ($pokemon->primary_type): ?>
                            Tipo: <?= e($pokemon->primary_type) ?><?php if ($pokemon->secondary_type): ?> / <?= e($pokemon->secondary_type) ?><?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="aspect-square bg-white/5 rounded flex items-center justify-center overflow-hidden">
                    <?php
                        $src = '';
                        if ($pokemon->image_blob && $pokemon->image_mime) {
                            $src = 'data:'.e($pokemon->image_mime).';base64,'.base64_encode($pokemon->image_blob);
                        } elseif ($pokemon->image_url) {
                            $src = e($pokemon->image_url);
                        }
                    ?>
                    <?php if ($src): ?>
                        <img src="<?= $src ?>" alt="<?= e($pokemon->name) ?>" loading="lazy" class="w-40 h-40 object-contain">
                    <?php else: ?>
                        <span class="text-white/40 text-sm">Sin imagen</span>
                    <?php endif; ?>
                </div>
                <dl class="mt-4 grid grid-cols-2 gap-2 text-sm text-white/70">
                    <div><dt class="text-white/50">Altura</dt><dd><?= e($pokemon->height ?? '—') ?></dd></div>
                    <div><dt class="text-white/50">Peso</dt><dd><?= e($pokemon->weight ?? '—') ?></dd></div>
                    <div><dt class="text-white/50">XP base</dt><dd><?= e($pokemon->base_experience ?? '—') ?></dd></div>
                    <div><dt class="text-white/50">Evolución</dt><dd><?= e($pokemon->evolution_stage ?? '—') ?></dd></div>
                </dl>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if ($pokemons->isEmpty()): ?>
        <p class="text-white/70 mt-8">No hay Pokémon que coincidan con la búsqueda.</p>
    <?php endif; ?>
    <div class="mt-8">
        <?= $pokemons->onEachSide(1)->links() ?>
    </div>

    <footer class="mt-8 text-sm text-white/60">
        Datos de <a class="underline" href="https://pokeapi.co/" target="_blank" rel="noreferrer">PokeAPI</a>.
        Hecho por <a class="underline" href="https://sergio15396.github.io/portfolio/" target="_blank" rel="noopener">Sergio Reyes</a> ·
        <a class="underline" href="https://github.com/sergio15396/pokedex-laravel" target="_blank" rel="noopener">Código</a>
    </footer>
</div>
</body>
</html>
