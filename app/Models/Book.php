<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'Judul',
        'Penulis',
        'Deskripsi',
        'Cover',
        'File_PDF',
        'Kategori',
        'Status',
    ];
}
