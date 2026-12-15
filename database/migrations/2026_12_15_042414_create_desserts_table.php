<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desserts', function (Blueprint $table) {
            $table->id('id_dessert');
            $table->string('gambar')->nullable();
            $table->string('nama_dessert', 150);
            $table->text('komposisi');
            $table->unsignedInteger('harga');
            $table->enum('kategori', ['Kue', 'Es', 'Puding', 'Gorengan']);
            $table->string('asal_daerah', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desserts');
    }
};