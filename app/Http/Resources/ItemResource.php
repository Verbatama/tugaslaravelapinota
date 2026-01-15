<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'kode'        => $this->kode,
            'nama_barang' => $this->nama_barang,
            'harga'       => $this->harga,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'status'  => 200,
            'message' => 'Items retrieved successfully',
        ];
    }
}

