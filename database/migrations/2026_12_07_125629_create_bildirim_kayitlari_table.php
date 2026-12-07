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
        Schema::create('bildirim_kayitlari', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surucu_id')->constrained('suruculer')->cascadeOnDelete();
            $table->foreignId('sarj_islemi_id')->constrained('sarj_islemleri')->cascadeOnDelete();
            $table->string('kanal', 30);
            $table->text('mesaj');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bildirim_kayitlari');
    }
};
