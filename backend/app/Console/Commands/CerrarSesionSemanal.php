<?php

namespace App\Console\Commands;

use App\Models\Sesion;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('sesiones:ciclar-semana')]
#[Description('Cierra la sesión de sala abierta actual y abre la siguiente (ciclo semanal).')]
class CerrarSesionSemanal extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        DB::transaction(function () {
            $sesionActual = Sesion::where('estado', 'abierta')
                ->latest('fecha_sala')
                ->lockForUpdate()
                ->first();

            if ($sesionActual) {
                $sesionActual->update(['estado' => 'cerrada']);
                $this->info("Sesión #{$sesionActual->id} ({$sesionActual->fecha_sala->toDateString()}) cerrada.");
            } else {
                $this->warn('No había ninguna sesión abierta.');
            }

            // Una semana después de la que se cierra (no "hoy"): si el comando
            // corre el mismo día en que la sesión actual se abrió —como puede pasar
            // en pruebas, o si un admin la abrió manualmente hoy mismo— usar "hoy"
            // colisionaría con la fecha de la sesión que se acaba de cerrar.
            $fechaNuevaSesion = $sesionActual
                ? $sesionActual->fecha_sala->copy()->addWeek()->toDateString()
                : now()->toDateString();

            $nuevaSesion = Sesion::firstOrCreate(
                ['fecha_sala' => $fechaNuevaSesion],
                ['estado' => 'abierta']
            );

            if ($nuevaSesion->wasRecentlyCreated) {
                $this->info("Sesión #{$nuevaSesion->id} ({$nuevaSesion->fecha_sala->toDateString()}) abierta.");
            } else {
                // Ya existía una sesión para hoy (ej. el comando se corrió dos veces
                // el mismo día); no se duplica, solo se asegura que quede abierta.
                $nuevaSesion->update(['estado' => 'abierta']);
                $this->warn("Ya existía una sesión para hoy (#{$nuevaSesion->id}); se dejó abierta.");
            }
        });

        return self::SUCCESS;
    }
}
