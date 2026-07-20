<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class PuntosReordenados implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public int $seccionId,
        public ?int $despachoId,
        public array $puntos,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'puntos.reordenados';
    }

    public function broadcastWith(): array
    {
        return [
            'seccion_id' => $this->seccionId,
            'despacho_id' => $this->despachoId,
            'puntos' => $this->puntos,
        ];
    }
}
