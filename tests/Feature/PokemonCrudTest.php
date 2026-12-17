<?php

namespace Tests\Feature;

use App\Models\Pokemon;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PokemonCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'api_id' => 152,
            'name' => 'Chikorita',
            'image_url' => 'https://example.com/chikorita.png',
            'primary_type' => 'grass',
            'secondary_type' => '',
            'height' => 9,
            'weight' => 64,
            'base_experience' => 64,
            'evolution_stage' => 1,
        ], $overrides);
    }

    private function pokemon(array $overrides = []): Pokemon
    {
        return Pokemon::create(array_merge([
            'api_id' => 25,
            'name' => 'pikachu',
            'image_url' => 'https://example.com/pikachu.png',
            'primary_type' => 'electric',
        ], $overrides));
    }

    public function test_index_is_public_and_lists_pokemon(): void
    {
        $this->pokemon();

        $this->get('/pokemons')
            ->assertOk()
            ->assertSee('pikachu')
            ->assertSee('Iniciar sesión para editar')
            ->assertDontSee('Eliminar');
    }

    public function test_index_can_search_by_name(): void
    {
        $this->pokemon();
        $this->pokemon(['api_id' => 4, 'name' => 'charmander', 'image_url' => 'https://example.com/charmander.png', 'primary_type' => 'fire']);

        $this->get('/pokemons?q=char')
            ->assertOk()
            ->assertSee('charmander')
            ->assertDontSee('pikachu');
    }

    public function test_guests_cannot_modify_pokemon(): void
    {
        $pokemon = $this->pokemon();

        $this->get('/pokemons/create')->assertRedirect('/login');
        $this->post('/pokemons', $this->payload())->assertRedirect('/login');
        $this->put("/pokemons/{$pokemon->id}", $this->payload())->assertRedirect('/login');
        $this->delete("/pokemons/{$pokemon->id}")->assertRedirect('/login');

        $this->assertDatabaseCount('pokemons', 1);
    }

    public function test_user_can_create_a_pokemon(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/pokemons', $this->payload())
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pokemons', ['api_id' => 152, 'name' => 'chikorita', 'secondary_type' => null]);
    }

    public function test_create_validates_input(): void
    {
        $this->pokemon();

        $this->actingAs(User::factory()->create())
            ->post('/pokemons', $this->payload([
                'api_id' => 25,                 // duplicado
                'image_url' => 'no-es-una-url',
                'primary_type' => 'banana',
                'evolution_stage' => 7,
            ]))
            ->assertSessionHasErrors(['api_id', 'image_url', 'primary_type', 'evolution_stage']);
    }

    public function test_user_can_update_a_pokemon(): void
    {
        $pokemon = $this->pokemon(['image_blob' => 'binary', 'image_mime' => 'image/png']);

        $this->actingAs(User::factory()->create())
            ->get("/pokemons/{$pokemon->id}/edit")
            ->assertOk()
            ->assertSee('Guardar cambios');

        $this->put("/pokemons/{$pokemon->id}", $this->payload(['api_id' => 25, 'name' => 'Raichu', 'evolution_stage' => 2]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pokemon->refresh();
        $this->assertSame('raichu', $pokemon->name);
        $this->assertSame(2, (int) $pokemon->evolution_stage);
        $this->assertNull($pokemon->image_blob); // la imagen cambió, se descarta la copia guardada
    }

    public function test_user_can_delete_a_pokemon(): void
    {
        $pokemon = $this->pokemon();

        $this->actingAs(User::factory()->create())
            ->delete("/pokemons/{$pokemon->id}")
            ->assertRedirect('/pokemons');

        $this->assertDatabaseMissing('pokemons', ['id' => $pokemon->id]);
    }
}
