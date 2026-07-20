<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class FilaGuardada implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $seccionId,
        public array $fila,
        public bool $esNueva,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'fila.guardada';
    }

    public function broadcastWith(): array
    {
        return [
            'seccion_id' => $this->seccionId,
            'fila' => $this->fila,
            'esNueva' => $this->esNueva,
        ];
    }
}
