<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    /**
     * Pluralisasi Laravel menebak tabel "education", jadi nama tabel ditulis eksplisit.
     */
    protected $table = 'educations';

    protected $fillable = ['institution', 'degree', 'major', 'start_year', 'end_year'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
        ];
    }
}
