<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    private const PER_PAGE = 9;

    /**
     * Daftar project published dalam bentuk JSON, 9 per halaman.
     * Latihan 1: mendukung ?search= dan ?category=slug (pola sama dengan PortfolioController).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $this->queryText($request, 'search');
        $category = $this->queryText($request, 'category');

        $projects = Project::published()
            ->with(['category', 'technologies'])
            ->when($search !== '', function (Builder $query) use ($search) {
                // % dan _ di-escape agar tidak diperlakukan sebagai wildcard LIKE
                $keyword = addcslashes($search, '%_\\');

                // Semua orWhere dibungkus SATU grup agar filter published tetap berlaku
                $query->where(function (Builder $group) use ($keyword) {
                    $group->where('title', 'like', "%{$keyword}%")
                        ->orWhere('short_description', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when($category !== '', function (Builder $query) use ($category) {
                $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $category));
            })
            // id sebagai pembeda agar urutan stabil antar halaman
            ->latest()
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            // search dan category ikut terbawa ke link halaman berikutnya
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    /**
     * Detail project lewat slug. Draft dianggap tidak ada (404).
     * Project soft-deleted dan ID numerik otomatis 404 karena route memakai {project:slug}.
     */
    public function show(Project $project): ProjectResource
    {
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies']);

        return new ProjectResource($project);
    }

    /**
     * Ambil parameter URL sebagai teks yang sudah di-trim.
     * Nilai berbentuk array (misalnya ?search[]=x) dianggap kosong agar tidak error.
     */
    private function queryText(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }
}
