<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    /**
     * is_read ada di fillable untuk seeder dan admin.
     * Controller publik hanya meneruskan hasil validated(), jadi is_read dari request tidak ikut tersimpan.
     */
    protected $fillable = ['name', 'email', 'subject', 'message', 'is_read'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
