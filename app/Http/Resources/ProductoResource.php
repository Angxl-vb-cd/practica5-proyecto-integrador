<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio'      => $this->precio,
            'stock'       => $this->stock,
            'imagen'      => $this->imagen, // 👈 Enviamos la propiedad cruda para asegurar compatibilidad total
            'imagen_url'  => $this->imagen ? 'http://localhost:8000/storage/' . $this->imagen : null,
            'created_at'  => $this->created_at,
        ];
    }
}