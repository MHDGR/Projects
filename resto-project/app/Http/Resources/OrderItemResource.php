<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'food_id'    => $this->food_id,
            'food_name'  => $this->food?->name,
            'quantity'   => $this->quantity,
            'unit_price' => $this->unit_price,
            'line_total' => $this->quantity * $this->unit_price,
        ];
    }
}
