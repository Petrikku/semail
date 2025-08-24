<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedFile extends Model
{
    protected $fillable = [
        'nama_file',
        'nama_asli',
        'path',
        'tipe_file',
        'ukuran_file',
        'uploaded_by',
    ];
}
