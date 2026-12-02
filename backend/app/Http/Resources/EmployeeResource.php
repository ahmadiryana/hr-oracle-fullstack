<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->emp_id,
            'nip' => $this->nip,
            'full_name' => $this->full_name,
            'salary' => (float) $this->salary,
            'hire_date' => $this->hire_date,
            // Lengkapi objek 'department' menggunakan $this->whenLoaded('department')
            // agar data departemen hanya dicetak jika relasinya sudah di-load (menghindari N+1 query)
            'department' => $this->whenLoaded('department', fn () => [
                'id' => (int) $this->department?->dept_id ?? null,
                'name' => $this->department?->dept_name ?? '-',
                'location' => $this->department?->location ?? '-',
            ]),
        ];
    }
}
