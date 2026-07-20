<?php

use App\Console\Commands\CerrarSesionSemanal;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Ciclo semanal: cierra la sesión de sala actual y abre la siguiente, cada
// lunes a las 6:00 a.m., antes de que empiece la jornada.
Schedule::command(CerrarSesionSemanal::class)->weeklyOn(1, '6:00')->withoutOverlapping();
