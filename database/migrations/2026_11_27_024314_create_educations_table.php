<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pertemuan 13: riwayat pendidikan untuk halaman /education. end_year null artinya masih berjalan.
     * Nama tabel ditulis manual karena pluralisasi Laravel menebak "education", bukan "educations".
     */
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('institution', 150);
            $table->string('degree', 50);
            $table->string('major', 150)->nullable();
            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
