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
        $this->assertSame(2, $punto->revisiones()->count());
        $this->assertSame('<p>hola</p>', $punto->revisiones()->oldest('id')->first()->contenido_html);
    }

    public function test_agrupa_cambios_del_mismo_autor_y_registra_varios_autores(): void
    {
        $punto = $this->crearPunto();
        $otro = Usuario::factory()->create(['despacho_id' => $punto->despacho_id]);
        $headers = ['X-Hocuspocus-Secret' => config('services.hocuspocus.internal_secret')];

        $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>uno</p>',
            'usuario_ids' => [$punto->creado_por],
        ], $headers)->assertOk();
        $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>dos</p>',
            'usuario_ids' => [$punto->creado_por],
        ], $headers)->assertOk();

        $this->assertSame(2, $punto->revisiones()->count());
        $this->assertSame('<p>dos</p>', $punto->revisiones()->latest('id')->first()->contenido_html);

        $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>tres</p>',
            'usuario_ids' => [$punto->creado_por, $otro->id],
        ], $headers)->assertOk();

        $this->assertSame(3, $punto->revisiones()->count());
        $this->assertSame([$punto->creado_por, $otro->id], $punto->revisiones()->latest('id')->first()->autores);
    }

    public function test_historial_solo_esta_disponible_para_su_despacho_o_admin(): void
    {
        $punto = $this->crearPunto();
        $dueno = Usuario::findOrFail($punto->creado_por);
        $ajeno = Usuario::factory()->create();
        $admin = Usuario::factory()->create(['rol' => 'admin', 'despacho_id' => null]);

        $this->actingAs($dueno)->getJson("/api/puntos/{$punto->id}/revisiones")
            ->assertOk()->assertJsonPath('revisiones.0.contenido_html', '<p>hola</p>');
        $this->actingAs($ajeno)->getJson("/api/puntos/{$punto->id}/revisiones")->assertForbidden();
        $this->actingAs($admin)->getJson("/api/puntos/{$punto->id}/revisiones")->assertOk();
    }

    public function test_restaurar_un_contenido_anterior_crea_revision_aunque_sea_inmediato(): void
    {
        $punto = $this->crearPunto();
        $headers = ['X-Hocuspocus-Secret' => config('services.hocuspocus.internal_secret')];

        $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>nuevo</p>',
            'usuario_id' => $punto->creado_por,
        ], $headers)->assertOk();
        $this->putJson("/api/internal/puntos/{$punto->id}/contenido", [
            'contenido_html' => '<p>hola</p>',
            'usuario_id' => $punto->creado_por,
        ], $headers)->assertOk();

        $this->assertSame(3, $punto->revisiones()->count());
        $this->assertSame(3, $punto->fresh()->version);
        $this->assertSame('<p>hola</p>', $punto->revisiones()->latest('id')->first()->contenido_html);
    }

    public function test_guardado_rest_crea_revision_y_mantiene_el_conflicto_de_version(): void
    {
        $punto = $this->crearPunto();
        $usuario = Usuario::findOrFail($punto->creado_por);

        $this->actingAs($usuario)->putJson("/api/puntos/{$punto->id}", [
            'contenido_html' => '<p>actualizado</p>',
            'version' => 1,
        ])->assertOk();

        $this->assertSame(2, $punto->revisiones()->count());
        $this->actingAs($usuario)->putJson("/api/puntos/{$punto->id}", [
            'contenido_html' => '<p>antiguo</p>',
            'version' => 1,
        ])->assertStatus(409);
        $this->assertSame('<p>actualizado</p>', $punto->fresh()->contenido_html);
    }
}
