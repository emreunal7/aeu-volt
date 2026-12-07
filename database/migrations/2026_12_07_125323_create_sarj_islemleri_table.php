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
        Schema::create('sarj_islemleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surucu_id')->constrained('suruculer')->cascadeOnDelete();
            $table->string('tarife_tipi', 30);
            $table->decimal('enerji_kwh', 8, 2);
            $table->decimal('birim_fiyat', 8, 2);
            $table->decimal('toplam_tutar', 10, 2);
            $table->string('istasyon_kodu', 30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sarj_islemleri');
    }
};
