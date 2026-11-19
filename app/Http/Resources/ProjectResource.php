<?php

namespace App\Http\Resources;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * Bentuk JSON satu project untuk API publik.
 * Hanya 6 key; id, status, description, dan timestamp sengaja tidak dikirim.
 *
 * @mixin Project
 */
class ProjectResource extends JsonResource
{
    /**
     * @return array{title: string, slug: string, summary: ?string, thumbnail: ?string, category: mixed, technologies: mixed}
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->short_description,
            'thumbnail' => $this->thumbnail_url,
            // whenLoaded: relasi hanya dibaca jika sudah di-eager load, jadi tidak ada N+1.
            // Project tanpa kategori menghasilkan null.
            'category' => $this->whenLoaded('category', fn (Category $category): string => $category->name),
            'technologies' => $this->whenLoaded(
                'technologies',
                fn (Collection $technologies): Collection => $technologies->sortBy('name')->pluck('name')->values(),
            ),
        ];
    }
}
