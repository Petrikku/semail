<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadedFile extends Model
{
    protected $fillable = [
        'nama',
        'nama_file',
        'nama_asli', 
        'path',
        'tipe_file',
        'mime_type',
        'ukuran_file',
        'uploaded_by',
    ];

    // Accessor untuk format ukuran file yang lebih readable
    public function getUkuranFileFormattedAttribute()
    {
        $bytes = $this->ukuran_file;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Scope untuk filter berdasarkan user yang upload
    public function scopeByUser($query, $userName)
    {
        return $query->where('uploaded_by', $userName);
    }

    // Scope untuk filter file yang diupload oleh guest
    public function scopeGuestUploads($query)
    {
        return $query->whereNull('uploaded_by');
    }

    // Scope untuk filter berdasarkan tipe file
    public function scopeByType($query, $type)
    {
        return $query->where('tipe_file', $type);
    }
}
