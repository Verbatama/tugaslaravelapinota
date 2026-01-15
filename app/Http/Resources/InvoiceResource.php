<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'no_nota'    => $this->no_nota,
            'tanggal'    => $this->tanggal,
            'total_harga'=> $this->total_harga,
            'created_at' => $this->created_at,

            // kalau ada relasi items
            'items' => ItemResource::collection($this->whenLoaded('items')),
        ];
    }
}