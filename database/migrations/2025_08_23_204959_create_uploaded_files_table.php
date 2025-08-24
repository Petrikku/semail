<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('uploaded_files', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Field baru untuk nama file
            $table->string('nama_file');
            $table->string('nama_asli');
            $table->string('path');
            $table->string('tipe_file'); // Field untuk tipe file (checksheet/master schedule)
            $table->string('mime_type'); // Rename dari tipe_file jadi mime_type
            $table->integer('ukuran_file');
            $table->string('uploaded_by')->nullable(); // untuk guest, ini null
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('uploaded_files');
    }
};