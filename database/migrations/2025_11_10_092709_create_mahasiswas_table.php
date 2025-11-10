<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id(); // Primary key (AI = auto increment)
            $table->string('nama'); // Kolom nama
            $table->string('nim')->unique(); // Kolom NIM, unik di database
            $table->string('prodi'); // Kolom prodi
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('mahasiswas');
    }
};
