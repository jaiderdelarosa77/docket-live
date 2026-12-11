<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class PuntoLiberado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $puntoId,
        public ?string $contenidoHtml = null,
        public ?int $version = null,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'punto.liberado';
    }

    public function broadcastWith(): array
    {
        return [
            'punto_id' => $this->puntoId,
            // Solo aplica a puntos de texto (null para contenedores de tabla). Se
            // usa para refrescar en silencio la tarjeta de quien esperaba el
            // bloqueo: como estaba deshabilitada, no tenía nada propio que
            // proteger, así que es seguro sincronizarla — evita que su primer
            // guardado choque por versión desactualizada.
            'contenido_html' => $this->contenidoHtml,
            'version' => $this->version,
        ];
    }
}
