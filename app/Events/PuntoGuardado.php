<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class PuntoGuardado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $sesionId,
        public array $punto,
        public bool $esNuevo,
    ) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel('sesion.'.$this->sesionId)];
    }

    public function broadcastAs(): string
    {
        return 'punto.guardado';
    }

    public function broadcastWith(): array
    {
        return ['punto' => $this->punto, 'esNuevo' => $this->esNuevo];
    }
}
