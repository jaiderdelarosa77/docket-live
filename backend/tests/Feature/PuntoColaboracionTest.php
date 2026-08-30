<?php

namespace Tests\Feature;

use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PuntoColaboracionTest extends TestCase
{
    use RefreshDatabase;

    private function crearPunto(array $atributos = []): Punto
    {
        $sesion = Sesion::create(['fecha_sala' => now()->toDateString(), 'estado' => 'abierta']);
        $seccion = Seccion::create([
            'codigo' => 'S1',
            'titulo' => 'Sección de prueba',
            'tipo_contenido' => 'texto_enriquecido',
            'orden' => 1,
        ]);
        $usuario = Usuario::factory()->create();

        return Punto::create(array_merge([
            'sesion_id' => $sesion->id,
            'seccion_id' => $seccion->id,
            'despacho_id' => $usuario->despacho_id,
            'tipo_punto' => 'texto',
            'numero_orden' => 1,
            'contenido_html' => '<p>hola</p>',
            'version' => 1,
            'creado_por' => $usuario->id,
            'actualizado_por' => $usuario->id,
        ], $atributos));
    }

    public function test_el_dueno_del_punto_recibe_un_token_de_colaboracion(): void
    {
        $punto = $this->crearPunto();
        $usuario = Usuario::where('despacho_id', $punto->despacho_id)->first();

        $response = $this->actingAs($usuario)->postJson("/api/puntos/{$punto->id}/token-colaboracion");

        $response->assertOk()->assertJsonStructure(['token']);
    }

    public function test_otro_despacho_no_puede_pedir_token_de_colaboracion(): void
    {
        $punto = $this->crearPunto();
        $otroUsuario = Usuario::factory()->create();

        $response = $this->actingAs($otroUsuario)->postJson("/api/puntos/{$punto->id}/token-colaboracion");

        $response->assertStatus(403);
    }

    public function test_no_se_emite_token_para_una_sesion_cerrada(): void
    {
        $punto = $this->crearPunto();
        $punto->sesion()->update(['estado' => 'cerrada']);
        $usuario = Usuario::where('despacho_id', $punto->despacho_id)->first();

        $response = $this->actingAs($usuario)->postJson("/api/puntos/{$punto->id}/token-colaboracion");

        $response->assertStatus(403);
    }

    public function test_endpoints_internos_requieren_el_secreto_compartido(): void
    {
        $punto = $this->crearPunto();

        $this->getJson("/api/internal/puntos/{$punto->id}")->assertStatus(401);

        $this->getJson("/api/internal/puntos/{$punto->id}", [
            'X-Hocuspocus-Secret' => config('services.hocuspocus.internal_secret'),
        ])->assertOk()->assertJson(['contenido_html' => '<p>hola</p>']);
    }

    public function test_guardar_contenido_interno_sanitiza_e_incrementa_version(): void
    {
        $punto = $this->crearPunto();

        $response = $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>actualizado</p><script>alert(1)</script>',
        ], [
            'X-Hocuspocus-Secret' => config('services.hocuspocus.internal_secret'),
        ]);

        $response->assertOk();
        $punto->refresh();
        $this->assertSame(2, $punto->version);
        $this->assertStringNotContainsString('<script>', $punto->contenido_html);
    }
}
