<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
    /**
     * projects_count hanya muncul jika query memakai withCount (berisi jumlah project published).
     *
     * @return array{id: int, name: string, slug: string, projects_count: mixed}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'projects_count' => $this->whenCounted('projects'),
        ];
    }
}
