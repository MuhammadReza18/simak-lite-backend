<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'mahasiswa_id' => $this->whenLoaded('mahasiswa', fn () => $this->mahasiswa?->id),
            'mahasiswa' => new MahasiswaResource($this->whenLoaded('mahasiswa')),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
