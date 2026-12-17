<?php
/** @var \App\Models\Pokemon $pokemon */
/** @var string[] $types */
$editing = $pokemon->exists;
$field = fn (string $name) => old($name, $pokemon->{$name});
$input = 'mt-1 w-full rounded bg-white/10 px-3 py-2 text-sm placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-blue-400';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $editing ? 'Editar '.e($pokemon->name) : 'Añadir Pokémon' ?> · Pokédex</title>
    <link rel="icon" href="/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #0b1020; }
    </style>
</head>
<body class="text-white">
<main class="max-w-2xl mx-auto px-4 py-10">
    <a href="<?= e(route('pokemons.index')) ?>" class="text-sm text-blue-300 hover:text-blue-200">← Volver a la Pokédex</a>
    <h1 class="mt-4 mb-6 text-2xl font-semibold capitalize"><?= $editing ? 'Editar '.e($pokemon->name) : 'Añadir Pokémon' ?></h1>

    <?php if ($errors->any()): ?>
        <div role="alert" class="mb-6 rounded-lg border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
            <p class="font-medium">Revisa estos campos:</p>
            <ul class="mt-1 list-disc pl-5">
                <?php foreach ($errors->all() as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e($editing ? route('pokemons.update', $pokemon) : route('pokemons.store')) ?>"
          class="grid grid-cols-1 sm:grid-cols-2 gap-5 rounded-lg border border-white/10 bg-white/5 p-6">
        <?= csrf_field() ?>
        <?php if ($editing): ?><?= method_field('PUT') ?><?php endif; ?>

        <label class="block text-sm">Número
            <input name="api_id" type="number" min="1" required value="<?= e($field('api_id')) ?>" class="<?= $input ?>">
        </label>
        <label class="block text-sm">Nombre
            <input name="name" type="text" maxlength="50" required value="<?= e($field('name')) ?>" class="<?= $input ?>">
        </label>

        <label class="block text-sm sm:col-span-2">URL de la imagen
            <input name="image_url" type="url" required value="<?= e($field('image_url')) ?>"
                   placeholder="https://…/sprite.png" class="<?= $input ?>">
        </label>

        <label class="block text-sm">Tipo principal
            <select name="primary_type" required class="<?= $input ?> capitalize">
                <option value="">Elige un tipo</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= $type ?>" <?= $field('primary_type') === $type ? 'selected' : '' ?>><?= $type ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="block text-sm">Tipo secundario
            <select name="secondary_type" class="<?= $input ?> capitalize">
                <option value="">Ninguno</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= $type ?>" <?= $field('secondary_type') === $type ? 'selected' : '' ?>><?= $type ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="block text-sm">Altura (dm)
            <input name="height" type="number" min="0" value="<?= e($field('height')) ?>" class="<?= $input ?>">
        </label>
        <label class="block text-sm">Peso (hg)
            <input name="weight" type="number" min="0" value="<?= e($field('weight')) ?>" class="<?= $input ?>">
        </label>
        <label class="block text-sm">Experiencia base
            <input name="base_experience" type="number" min="0" value="<?= e($field('base_experience')) ?>" class="<?= $input ?>">
        </label>
        <label class="block text-sm">Fase evolutiva
            <select name="evolution_stage" class="<?= $input ?>">
                <option value="">Sin indicar</option>
                <?php foreach ([1, 2, 3] as $stage): ?>
                    <option value="<?= $stage ?>" <?= (string) $field('evolution_stage') === (string) $stage ? 'selected' : '' ?>><?= $stage ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="sm:col-span-2 flex justify-end gap-3 pt-2">
            <a href="<?= e(route('pokemons.index')) ?>" class="rounded px-4 py-2 text-sm text-white/70 hover:text-white">Cancelar</a>
            <button class="rounded bg-emerald-600 px-4 py-2 text-sm font-medium hover:bg-emerald-500"><?= $editing ? 'Guardar cambios' : 'Añadir' ?></button>
        </div>
    </form>
</main>
</body>
</html>
