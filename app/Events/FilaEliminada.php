<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class FilaEliminada implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $seccionId,
        public int $puntoId,
        public int $filaIdEliminada,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'fila.eliminada';
    }

    public function broadcastWith(): array
    {
        return [
            'seccion_id' => $this->seccionId,
            'punto_id' => $this->puntoId,
            'fila_id_eliminada' => $this->filaIdEliminada,
        ];
    }
}
