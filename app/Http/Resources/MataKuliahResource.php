<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MataKuliahResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'dosen_id' => $this->dosen_id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'sks' => $this->sks,
            'jumlah_mahasiswa' => $this->whenCounted('mahasiswas'),
            'dosen' => new DosenResource($this->whenLoaded('dosen')),
            'mahasiswas' => MahasiswaResource::collection($this->whenLoaded('mahasiswas')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
