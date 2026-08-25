<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'due_date' => $this->due_date?->format('Y-m-d'), // format tanggal null safety, tidak error jika due_date null

            // Ini adalah field yang tidak ada di database tapi di-compute on the fly. Client bisa langsung menggunakan boolean ini tanpa perlu calculate sendiri.
            'is_overdue' => $this->due_date && $this->due_date->isPast() && $this->status !== 'completed',
            
            'created_at' => $this->created_at->toISOString(), // standart ISO APIs
            'update_at' => $this->updated_at->toISOString(), // standart ISO APIs
        ];
    }
}
