<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama pemberi testimoni
            $table->string('position')->nullable(); // Contoh: CEO di Tech Corp
            $table->string('avatar')->nullable(); // Foto profil pemberi ulasan
            $table->text('message'); // Isi testimoni
            $table->integer('rating')->default(5); // Skor bintang 1-5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
