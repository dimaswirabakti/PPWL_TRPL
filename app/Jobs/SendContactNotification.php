<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Pertemuan 13: notifikasi pesan contact yang dijalankan worker queue, bukan saat request.
 */
class SendContactNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Dicoba paling banyak 2 kali sebelum dipindah ke tabel failed_jobs.
     */
    public int $tries = 2;

    public function __construct(public Contact $contact) {}

    /**
     * sleep(3) meniru proses lambat (misalnya kirim email) agar beda sync dan async terlihat.
     */
    public function handle(): void
    {
        sleep(3);

        Log::info("Pesan baru dari {$this->contact->name}", ['contact_id' => $this->contact->id]);
    }

    /**
     * Dipanggil sekali setelah semua percobaan habis.
     */
    public function failed(Throwable $e): void
    {
        Log::error("Job gagal untuk pesan #{$this->contact->id}: {$e->getMessage()}", ['contact_id' => $this->contact->id]);
    }
}
