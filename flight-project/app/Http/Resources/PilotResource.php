<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PilotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'first_name'     => $this->first_name,
            'last_name'      => $this->last_name,
            'personnel_code' => $this->personnel_code,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'status'         => $this->status,
        ];
    }
}
