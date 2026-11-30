<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'status'      => $this->status,
            'subtotal'    => $this->subtotal,
            'discount'    => $this->discount,
            'tax'         => $this->tax,
            'final_price' => $this->final_price,
            'created_at'  => $this->created_at?->toDateTimeString(),
            'items'       => OrderItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
