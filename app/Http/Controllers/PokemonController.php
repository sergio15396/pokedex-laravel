<?php

namespace App\Http\Controllers;

use App\Models\Pokemon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PokemonController extends Controller
{
    public const TYPES = [
        'normal', 'fire', 'water', 'grass', 'electric', 'ice', 'fighting', 'poison', 'ground',
        'flying', 'psychic', 'bug', 'rock', 'ghost', 'dragon', 'dark', 'steel', 'fairy',
    ];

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

        $pokemons = $query->orderBy('api_id')->paginate(20)->withQueryString();

        return view('pokemons.index', compact('pokemons'));
    }

    public function create(): View
    {
        $pokemon = new Pokemon([
            'api_id' => (int) Pokemon::max('api_id') + 1,
        ]);

        return view('pokemons.form', ['pokemon' => $pokemon, 'types' => self::TYPES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $pokemon = Pokemon::create($this->validated($request));

        return redirect()
            ->route('pokemons.index', ['q' => $pokemon->name])
            ->with('status', "Se ha añadido a {$pokemon->name}.");
    }

    public function edit(Pokemon $pokemon): View
    {
        return view('pokemons.form', ['pokemon' => $pokemon, 'types' => self::TYPES]);
    }

    public function update(Request $request, Pokemon $pokemon): RedirectResponse
    {
        $data = $this->validated($request, $pokemon);

        // Si cambia la URL de la imagen, se descarta la imagen guardada en la base de datos
        if ($data['image_url'] !== $pokemon->image_url) {
            $data['image_blob'] = null;
            $data['image_mime'] = null;
        }

        $pokemon->update($data);

        return redirect()
            ->route('pokemons.index', ['q' => $pokemon->name])
            ->with('status', "Se ha actualizado a {$pokemon->name}.");
    }

    public function destroy(Pokemon $pokemon): RedirectResponse
    {
        $name = $pokemon->name;
        $pokemon->delete();

        return redirect()
            ->route('pokemons.index')
            ->with('status', "Se ha eliminado a {$name}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Pokemon $pokemon = null): array
    {
        $data = $request->validate([
            'api_id' => ['required', 'integer', 'min:1', 'max:99999', Rule::unique('pokemons', 'api_id')->ignore($pokemon)],
            'name' => ['required', 'string', 'max:50'],
            'image_url' => ['required', 'url', 'max:255'],
            'primary_type' => ['required', Rule::in(self::TYPES)],
            'secondary_type' => ['nullable', Rule::in(self::TYPES), 'different:primary_type'],
            'height' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'weight' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'base_experience' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'evolution_stage' => ['nullable', 'integer', 'between:1,3'],
        ], [], [
            'api_id' => 'número',
            'name' => 'nombre',
            'image_url' => 'URL de la imagen',
            'primary_type' => 'tipo principal',
            'secondary_type' => 'tipo secundario',
            'height' => 'altura',
            'weight' => 'peso',
            'base_experience' => 'experiencia base',
            'evolution_stage' => 'fase evolutiva',
        ]);

        $data['name'] = mb_strtolower(trim($data['name']));
        $data['species_name'] = $data['name'];

        return $data;
    }
}
