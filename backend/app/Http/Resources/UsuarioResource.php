<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'correo' => $this->correo,
            'rol' => $this->rol,
            'despacho_id' => $this->despacho_id,
            'activo' => $this->activo,
            'asistente_habilitado' => $this->asistente_habilitado,
            'despacho' => DespachoResource::make($this->whenLoaded('despacho')),
        ];
    }
}
