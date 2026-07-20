<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class FilasReordenadas implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $seccionId,
        public int $puntoId,
        public array $filas,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'filas.reordenadas';
    }

    public function broadcastWith(): array
    {
        return [
            'seccion_id' => $this->seccionId,
            'punto_id' => $this->puntoId,
            'filas' => $this->filas,
        ];
    }
}
