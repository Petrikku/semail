<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'nama',
        'email_tujuan',
        'judul',
        'isi',
        'tanggal_dikirim',
        'status',
    ];
}
