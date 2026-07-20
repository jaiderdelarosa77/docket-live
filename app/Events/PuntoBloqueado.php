<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class PuntoBloqueado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $puntoId,
        public int $bloqueadoPorId,
        public string $bloqueadoPorNombre,
        public string $bloqueadoHasta,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'punto.bloqueado';
    }

    public function broadcastWith(): array
    {
        return [
            'punto_id' => $this->puntoId,
            'bloqueado_por_id' => $this->bloqueadoPorId,
            'bloqueado_por_nombre' => $this->bloqueadoPorNombre,
            'bloqueado_hasta' => $this->bloqueadoHasta,
        ];
    }
}
