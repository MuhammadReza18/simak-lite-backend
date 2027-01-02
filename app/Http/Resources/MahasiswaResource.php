<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'nim' => $this->nim,
            'nama' => $this->nama,
            'prodi' => $this->prodi,
            'semester' => $this->semester,
            'email' => $this->email,
            'status' => $this->status,
            'total_sks' => $this->whenLoaded('mataKuliah', fn () => $this->mataKuliah->sum('sks')),
            'mata_kuliah' => MataKuliahResource::collection($this->whenLoaded('mataKuliah')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
