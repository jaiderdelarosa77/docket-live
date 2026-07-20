<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * "/" requiere sesión: un visitante sin autenticar va a /login, no 200.
     */
    public function test_un_invitado_es_redirigido_a_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Un usuario activo autenticado sí puede entrar. Sirve además de guardia
     * de regresión para el atributo `activo`: Usuario::factory() (a
     * diferencia de un Usuario::create() sin ese campo) lo deja hidratado en
     * true, así que AsegurarUsuarioActivo no lo desloguea.
     */
    public function test_un_usuario_activo_autenticado_entra_a_la_home(): void
    {
        \App\Models\Sesion::where('estado', 'abierta')->update(['estado' => 'cerrada']);

        $usuario = Usuario::factory()->create();

        $response = $this->actingAs($usuario)->get('/');

        $response->assertOk();
    }
}
