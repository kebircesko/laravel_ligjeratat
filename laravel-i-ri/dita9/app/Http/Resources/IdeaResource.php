<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IdeaResource extends JsonResource
{
    // Resource përcakton kontratën publike: cilat fusha të idesë dalin në JSON.
    public function toArray(Request $request): array
    {
        // Zgjedhim fushat shprehimisht; nuk nxjerrim përdoruesin, emailin ose fjalëkalimin.
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category->name,
        ];
    }
}
