<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PuntoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'seccion_id' => $this->seccion_id,
            'tipo_punto' => $this->tipo_punto,
            'numero_orden' => $this->numero_orden,
            'etiqueta' => $this->seccion->codigo.'.'.$this->numero_orden,
            'contenido_html' => $this->contenido_html,
            'despacho_id' => $this->despacho_id,
            'despacho' => DespachoResource::make($this->whenLoaded('despacho')),
            'version' => $this->version,
            'filas' => $this->tipo_punto === 'tabla_sierju'
                ? PuntoFilaResource::collection($this->filas)
                : [],
        ];
    }
}
