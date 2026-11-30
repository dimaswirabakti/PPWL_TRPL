<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Pertemuan 13: kelola pengalaman untuk halaman /about.
 * Setiap perubahan menghapus cache portfolio.experiences agar /about langsung menampilkan data baru.
 */
class ExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = Experience::orderByDesc('start_date')->orderByDesc('id')->get();

        return view('experiences.index', compact('experiences'));
    }

    public function create(): View
    {
        return view('experiences.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Experience::create($this->validatedData($request));

        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->validatedData($request));

        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    /**
     * Hapus permanen (tabel experiences tidak memakai soft delete).
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        Cache::forget('portfolio.experiences');

        return redirect()->route('experiences.index')
            ->with('success', 'Pengalaman berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh store() dan update().
     *
     * @return array{company: string, position: string, start_date: string, end_date: ?string, description: ?string}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'company' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'company.required' => 'Perusahaan atau organisasi wajib diisi.',
            'company.string' => 'Perusahaan atau organisasi harus berupa teks.',
            'company.max' => 'Perusahaan atau organisasi maksimal 150 karakter.',
            'position.required' => 'Posisi wajib diisi.',
            'position.string' => 'Posisi harus berupa teks.',
            'position.max' => 'Posisi maksimal 150 karakter.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.date' => 'Tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);
    }
}
