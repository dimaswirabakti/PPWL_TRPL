<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Pertemuan 13: kelola riwayat pendidikan untuk halaman /education.
 * Setiap perubahan menghapus cache portfolio.educations agar /education langsung menampilkan data baru.
 */
class EducationController extends Controller
{
    public function index(): View
    {
        $educations = Education::orderByDesc('start_year')->orderByDesc('id')->get();

        return view('educations.index', compact('educations'));
    }

    public function create(): View
    {
        return view('educations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Education::create($this->validatedData($request));

        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $education->update($this->validatedData($request));

        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil diperbarui.');
    }

    /**
     * Hapus permanen (tabel educations tidak memakai soft delete).
     */
    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        Cache::forget('portfolio.educations');

        return redirect()->route('educations.index')
            ->with('success', 'Pendidikan berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh store() dan update().
     * Batas tahun dihitung dari tahun berjalan agar tidak perlu diubah setiap tahun.
     *
     * @return array{institution: string, degree: string, major: ?string, start_year: int|string, end_year: int|string|null}
     */
    private function validatedData(Request $request): array
    {
        $maxStartYear = now()->year + 1;
        $maxEndYear = now()->year + 10;

        return $request->validate([
            'institution' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:50'],
            'major' => ['nullable', 'string', 'max:150'],
            'start_year' => ['required', 'integer', 'between:1990,'.$maxStartYear],
            'end_year' => ['nullable', 'integer', 'gte:start_year', 'max:'.$maxEndYear],
        ], [
            'institution.required' => 'Institusi wajib diisi.',
            'institution.string' => 'Institusi harus berupa teks.',
            'institution.max' => 'Institusi maksimal 150 karakter.',
            'degree.required' => 'Jenjang wajib diisi.',
            'degree.string' => 'Jenjang harus berupa teks.',
            'degree.max' => 'Jenjang maksimal 50 karakter.',
            'major.string' => 'Jurusan harus berupa teks.',
            'major.max' => 'Jurusan maksimal 150 karakter.',
            'start_year.required' => 'Tahun mulai wajib diisi.',
            'start_year.integer' => 'Tahun mulai harus berupa angka bulat.',
            'start_year.between' => "Tahun mulai harus antara 1990 dan {$maxStartYear}.",
            'end_year.integer' => 'Tahun selesai harus berupa angka bulat.',
            'end_year.gte' => 'Tahun selesai tidak boleh lebih kecil dari tahun mulai.',
            'end_year.max' => "Tahun selesai paling lambat {$maxEndYear}.",
        ]);
    }
}
