<?php

use App\Models\Sesion;
use Illuminate\Support\Facades\Broadcast;

// Cualquier usuario autenticado puede escuchar los cambios de una sesión: todo
// el contenido de una sesión ya es visible para cualquiera que la vea (las
// reglas de "solo puedo editar lo mío" se validan en los controladores, no
// aquí — este canal solo entrega notificaciones de que algo cambió).
Broadcast::channel('sesion.{sesionId}', function ($usuario, $sesionId) {
    return Sesion::whereKey($sesionId)->exists();
});
