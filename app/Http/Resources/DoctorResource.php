<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor_code' => $this->doctor_code,
            'name' => $this->name,
            'specialization' => $this->specialization,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
            'poli' => $this->whenLoaded('poli', function () {
                return $this->poli ? [
                    'id' => $this->poli->id,
                    'code' => $this->poli->code,
                    'name' => $this->poli->name,
                ] : null;
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
