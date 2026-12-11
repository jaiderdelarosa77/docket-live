<?php

namespace Tests\Feature;

use App\Models\Sesion;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Un endpoint protegido requiere sesión: un invitado sin autenticar recibe
     * 401 JSON, no un redirect (ya no hay páginas Blade que redirigir).
     */
    public function test_un_invitado_recibe_401_en_un_endpoint_protegido(): void
    {
        $response = $this->getJson('/api/sesion-activa');

        $response->assertStatus(401);
    }

    /**
     * Un usuario activo autenticado sí puede entrar. Sirve además de guardia
     * de regresión para el atributo `activo`: Usuario::factory() (a
     * diferencia de un Usuario::create() sin ese campo) lo deja hidratado en
     * true, así que AsegurarUsuarioActivo no lo desloguea.
     */
    public function test_un_usuario_activo_autenticado_entra_a_sesion_activa(): void
    {
        Sesion::where('estado', 'abierta')->update(['estado' => 'cerrada']);

        $usuario = Usuario::factory()->create();

        $response = $this->actingAs($usuario)->getJson('/api/sesion-activa');

        $response->assertOk();
    }
}
