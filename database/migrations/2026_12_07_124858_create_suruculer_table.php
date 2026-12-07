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
        Schema::create('suruculer', function (Blueprint $table) {
            $table->id();
            $table->string('ad_soyad', 100);
            $table->string('plaka', 20)->unique();
            $table->string('arac_modeli', 100);
            $table->decimal('bakiye', 10, 2)->default(0);
            $table->string('bildirim_tercihi', 30)->default('arac_ekrani');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suruculer');
    }
};
