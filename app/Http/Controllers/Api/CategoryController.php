<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    /**
     * Latihan 2: semua kategori urut nama, tanpa pagination.
     * projects_count hanya menghitung project published agar jumlah draft tidak terlihat publik.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::withCount(['projects' => fn (Builder $query) => $query->published()])
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }
}
