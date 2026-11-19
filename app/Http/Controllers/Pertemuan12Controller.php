<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as RouteDefinition;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class Pertemuan12Controller extends Controller
{
    // Route khusus Pertemuan 12 yang ditampilkan pada tabel
    private const ROUTE_NAMES = [
        'api.projects.index',
        'api.projects.show',
        'api.categories.index',
        'api.technologies.index',
        'contact',
        'contact.store',
        'contacts.index',
        'contacts.show',
    ];

    // Limiter bernama yang didefinisikan di AppServiceProvider
    private const LIMITER_NAMES = [
        'portfolio-api' => 'Semua route /api',
        'contact' => 'POST /contact',
    ];

    public function index(): View
    {
        $routes = collect(self::ROUTE_NAMES)
            ->map(fn (string $name) => Route::getRoutes()->getByName($name))
            ->filter()
            ->map(function (RouteDefinition $route): array {
                $middleware = array_values(array_filter(
                    $route->gatherMiddleware(),
                    fn ($item) => is_string($item) && ! in_array($item, ['web', 'api'], true),
                ));
                $methods = array_values(array_diff($route->methods(), ['HEAD']));
                $throttle = collect($middleware)->first(fn (string $item) => str_starts_with($item, 'throttle:'));

                return [
                    'methods' => implode('|', $methods),
                    'uri' => '/'.ltrim($this->uriWithBindingFields($route), '/'),
                    'name' => $route->getName(),
                    'locked' => in_array('auth', $middleware, true),
                    'access' => in_array('auth', $middleware, true) ? 'Harus login' : 'Publik',
                    'throttle' => $throttle ? substr($throttle, strlen('throttle:')) : null,
                    // Hanya GET tanpa parameter yang bisa langsung diklik
                    'linkable' => $methods === ['GET'] && ! str_contains($route->uri(), '{'),
                ];
            })
            ->values();

        return view('pertemuan12.index', [
            'routes' => $routes,
            'limiters' => $this->limiters(),
            'examples' => $this->examples(),
        ]);
    }

    /**
     * Baca nilai limiter langsung dari RateLimiter agar angka di halaman tidak ditulis dua kali.
     * Closure limiter dipanggil dengan request tiruan hanya untuk membaca konfigurasinya.
     *
     * @return list<array{name: string, scope: string, max_attempts: int, decay_seconds: int}>
     */
    private function limiters(): array
    {
        $limiters = [];

        foreach (self::LIMITER_NAMES as $name => $scope) {
            $callback = RateLimiter::limiter($name);

            if (! $callback) {
                continue;
            }

            /** @var Limit $limit */
            $limit = Arr::first(Arr::wrap($callback(Request::create('/'))));

            $limiters[] = [
                'name' => $name,
                'scope' => $scope,
                'max_attempts' => $limit->maxAttempts,
                'decay_seconds' => $limit->decaySeconds,
            ];
        }

        return $limiters;
    }

    /**
     * Tampilkan kolom binding pada URI, misalnya api/projects/{project} menjadi api/projects/{project:slug}.
     */
    private function uriWithBindingFields(RouteDefinition $route): string
    {
        $uri = $route->uri();

        foreach ($route->bindingFields() as $parameter => $field) {
            $uri = str_replace('{'.$parameter.'}', '{'.$parameter.':'.$field.'}', $uri);
        }

        return $uri;
    }

    /**
     * Contoh tautan "coba langsung". Slug diambil dari data yang benar-benar ada.
     *
     * @return list<array{label: string, url: string}>
     */
    private function examples(): array
    {
        $category = Category::whereHas('projects', fn ($query) => $query->published())
            ->withCount(['projects' => fn ($query) => $query->published()])
            ->orderByDesc('projects_count')
            ->first();

        $project = Project::published()->whereNotNull('slug')->latest()->first();

        $examples = [
            ['label' => 'Daftar project (halaman 1)', 'url' => route('api.projects.index')],
            ['label' => 'Cari kata "laravel"', 'url' => route('api.projects.index', ['search' => 'laravel'])],
        ];

        if ($category) {
            $examples[] = ['label' => "Kategori {$category->name}", 'url' => route('api.projects.index', ['category' => $category->slug])];
        }

        if ($project) {
            $examples[] = ['label' => "Detail lewat slug: {$project->title}", 'url' => route('api.projects.show', $project)];
        }

        $examples[] = ['label' => 'Daftar kategori dan jumlah project published', 'url' => route('api.categories.index')];
        $examples[] = ['label' => 'Daftar technology', 'url' => route('api.technologies.index')];
        $examples[] = ['label' => 'Form contact', 'url' => route('contact')];

        return $examples;
    }
}
