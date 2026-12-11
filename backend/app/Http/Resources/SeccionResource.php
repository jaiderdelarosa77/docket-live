<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeccionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'tipo_contenido' => $this->tipo_contenido,
            'orden' => $this->orden,
            'despachos' => DespachoResource::collection($this->whenLoaded('despachos')),
            'tiene_puntos' => $this->when($this->exists, fn () => $this->puntos()->exists()),
        ];
    }
}
