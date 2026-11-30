<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalProjects' => Project::count(),
            'publishedProjects' => Project::published()->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            // Pertemuan 12: jumlah pesan dari form contact
            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'latestProjects' => Project::with('category')->latest()->take(5)->get(),
            // Latihan: 5 skill yang paling banyak dipakai project
            'topSkills' => Skill::withCount('projects')
                ->orderByDesc('projects_count')
                ->orderBy('name')
                ->take(5)
                ->get(),
            // Latihan: jumlah project di setiap kategori
            'categories' => Category::withCount('projects')->orderBy('name')->get(),
            // Pertemuan 13: status key cache portfolio dan isi antrean, selalu dihitung langsung (tidak di-cache)
            'cacheStatus' => self::cacheStatus(),
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }

    /**
     * Pertemuan 13: hapus hanya key portfolio.* dari config/portfolio.php.
     * Tidak memakai Cache::flush() karena tabel cache juga menyimpan counter throttle dan sinyal queue:restart.
     */
    public function clearCache(): RedirectResponse
    {
        foreach (array_keys(config('portfolio.cache_keys')) as $key) {
            Cache::forget($key);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }

    /**
     * Status setiap key cache portfolio. Dipakai juga oleh halaman Pertemuan 13.
     *
     * @return list<array{key: string, label: string, ttl: int, cached: bool}>
     */
    public static function cacheStatus(): array
    {
        return collect(config('portfolio.cache_keys'))
            ->map(fn (array $item, string $key): array => [
                'key' => $key,
                'label' => $item['label'],
                'ttl' => $item['ttl'],
                'cached' => Cache::has($key),
            ])
            ->values()
            ->all();
    }
}
