<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribution_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('session_id')
                  ->constrained('distribution_sessions')
                  ->cascadeOnDelete();

            $table->foreignId('donation_id')
                  ->constrained('food_donations')
                  ->cascadeOnDelete();

            $table->foreignId('recipient_id')
                  ->constrained('recipients')
                  ->cascadeOnDelete();

            $table->decimal('norm_jumlah_makanan',   10, 6)->default(0);
            $table->decimal('norm_jarak',             10, 6)->default(0);
            $table->decimal('norm_urgensi_penerima',  10, 6)->default(0);
            $table->decimal('norm_waktu_kadaluarsa',  10, 6)->default(0);
            $table->decimal('norm_kapasitas',         10, 6)->default(0);

            $table->decimal('y_score',    10, 6);
            $table->unsignedInteger('rank');
            $table->string('kategori_distribusi', 50)->nullable(); // Prioritas Utama / Menengah / Rendah

            $table->decimal('jarak_km',         8, 3)->default(0);
            $table->string('kategori_jarak',    50)->nullable();
            $table->decimal('jumlah_makanan',   8, 2)->default(0);
            $table->unsignedSmallInteger('waktu_kadaluarsa')->default(0);
            $table->unsignedTinyInteger('urgensi_penerima')->default(3);
            $table->unsignedTinyInteger('kapasitas')->default(3);

            $table->enum('status_distribusi', [
                'direkomendasikan',
                'dikonfirmasi',
                'selesai',
                'dibatalkan',
            ])->default('direkomendasikan');

            $table->timestamp('distributed_at')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index(['session_id', 'rank']);
            $table->index(['donation_id', 'recipient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribution_results');
    }
};