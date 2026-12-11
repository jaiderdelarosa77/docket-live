<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class PuntoEliminado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $seccionId,
        public ?int $despachoId,
        public int $puntoIdEliminado,
        public array $puntosRestantes,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'punto.eliminado';
    }

    public function broadcastWith(): array
    {
        return [
            'seccion_id' => $this->seccionId,
            'despacho_id' => $this->despachoId,
            'punto_id_eliminado' => $this->puntoIdEliminado,
            'puntos_restantes' => $this->puntosRestantes,
        ];
    }
}
