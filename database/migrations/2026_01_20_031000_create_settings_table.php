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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name');
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();

            // Branding & Palet Warna
            $table->string('primary_color')->default('#0d6efd');
            $table->string('secondary_color')->default('#6c757d');

            // Kontak & Footer
            $table->text('address')->nullable();
            $table->text('map_embed')->nullable();
            $table->string('email_official')->nullable();
            $table->string('whatsapp')->nullable(); // Format: 628xxx
            $table->string('instagram_url')->nullable();
            $table->text('footer_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
