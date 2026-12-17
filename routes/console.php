<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Demo pública: cada noche se vuelven a importar los 151 Pokémon originales,
// así se recuperan los que se hayan editado o borrado durante el día.
Schedule::command('app:import-pokemons --all')->dailyAt('04:00');
