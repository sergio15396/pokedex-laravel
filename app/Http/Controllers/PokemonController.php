<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PokemonController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pokemon::query();

        if ($request->has('evolution')) {
            $raw = $request->query('evolution');
            if (is_numeric($raw)) {
                $query->where('evolution_stage', (int) $raw);
            }
        }

        $type = $request->string('type')->trim()->lower()->toString();
        if ($type !== '' && $type !== 'all') {
            $query->where(function ($q) use ($type) {
                $q->where('primary_type', $type)
                    ->orWhere('secondary_type', $type);
            });
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where('name', 'like', '%'.mb_strtolower($search).'%');
        }

        // Solo la primera generación (los 151 primeros)
        $query->where('api_id', '<=', 151);

        $pokemons = $query->orderBy('api_id')->paginate(20)->withQueryString();

        return view('pokemons.index', compact('pokemons'));
    }
}
