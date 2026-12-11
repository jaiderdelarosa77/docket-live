<?php

namespace Tests\Feature;

use App\Models\Seccion;
use App\Models\Sesion;
use App\Models\Usuario;
use Database\Seeders\SeccionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermisosEstudioTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_solicitudes_de_estudio_se_guardan_y_se_muestran_en_la_sala(): void
    {
        $usuario = Usuario::factory()->create();
        $sesion = Sesion::create(['fecha_sala' => now()->toDateString(), 'estado' => 'abierta']);
        $this->seed(SeccionSeeder::class);

        $seccion = Seccion::where('codigo', 'G.4')->firstOrFail();
        $fila = $this->actingAs($usuario)
            ->postJson("/api/secciones/{$seccion->id}/filas")
            ->assertCreated()
            ->assertJsonCount(11, 'fila.datos')
            ->json('fila');

        $this->putJson("/api/filas/{$fila['id']}", [
            'datos' => ['nombres' => 'Solicitante de prueba', 'turno_habeas_corpus' => 'N', 'ponencia' => 'F'],
        ])->assertOk();

        $rutaDatos = "puntos_por_seccion.{$seccion->id}.0.filas.0.datos";

        $this->getJson('/api/sesion-activa')->assertOk()
            ->assertJsonPath("$rutaDatos.nombres", 'Solicitante de prueba');

        $this->getJson("/api/sala/{$sesion->id}")->assertOk()
            ->assertJsonPath("$rutaDatos.ponencia", 'F');
    }
}
