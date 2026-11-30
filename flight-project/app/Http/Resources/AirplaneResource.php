<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AirplaneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'company'            => $this->company,
            'model'              => $this->model,
            'manufacture_year'   => $this->manufacture_year,
            'passenger_capacity' => $this->passenger_capacity,
            'status'             => $this->status,
        ];
    }
}
