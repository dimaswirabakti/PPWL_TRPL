<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactNotification;
use Illuminate\View\View;
use ReflectionProperty;

class Pertemuan13Controller extends Controller
{
    /**
     * Angka TTL dari config/portfolio.php dan jumlah percobaan dari job,
     * agar teks halaman tidak menulis ulang nilai yang bisa berubah.
     */
    public function index(): View
    {
        $cacheStatus = DashboardController::cacheStatus();

        return view('pertemuan13.index', [
            'cacheStatus' => $cacheStatus,
            'ttl' => array_column($cacheStatus, 'ttl', 'key'),
            'jobTries' => (new ReflectionProperty(SendContactNotification::class, 'tries'))->getDefaultValue(),
        ]);
    }
}
