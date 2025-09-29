<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id(); // Kolom ID auto-increment primary key
            $table->string('title'); // Kolom untuk judul artikel
            $table->string('author')->nullable(); // Kolom untuk nama penulis
            $table->string('status')->default('draft'); // Kolom status (Published, Draft)
            $table->string('category')->nullable(); // Kolom untuk kategori
            $table->text('excerpt')->nullable(); // Kolom untuk ringkasan singkat
            $table->longText('content'); // Kolom untuk isi konten artikel
            $table->integer('views')->default(0); // Kolom untuk jumlah pembaca
            $table->timestamp('published_at')->nullable(); // Kolom untuk tanggal publikasi
            $table->timestamps(); // Kolom 'created_at' dan 'updated_at' otomatis
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
    }
};