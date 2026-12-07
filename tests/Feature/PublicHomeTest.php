<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_is_public_and_presents_the_project_with_guest_links(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Biblioteca Digital')
            ->assertSee('Por qué importan las bibliotecas digitales')
            ->assertSee('Laravel')->assertSee('SQLite')->assertSee('PhpSpreadsheet')
            ->assertSee('Contacto de demostración')->assertSee('biblioteca@example.org')
            ->assertSee('Nohelis Castro')->assertSee('Ambar Greco')
            ->assertSee('Hanna Licona')->assertSee('Adriana Mendoza')
            ->assertSee(route('login'))->assertSee(route('register'));
    }

    public function test_home_links_authenticated_users_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get(route('home'))
            ->assertOk()->assertSee('Ir al panel')->assertSee(route('dashboard'));
    }
}
