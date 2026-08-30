<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PuntoFilaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'punto_id' => $this->punto_id,
            'despacho_id' => $this->despacho_id,
            'despacho' => DespachoResource::make($this->whenLoaded('despacho')),
            'orden' => $this->orden,
            'datos' => $this->datos,
        ];
    }
}
