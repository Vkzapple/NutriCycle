<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribution_sessions', function (Blueprint $table) {
            $table->id();

            $table->string('session_name', 100)->nullable();

            $table->string('center_name', 100)->nullable();
            $table->decimal('center_lat', 10, 7);
            $table->decimal('center_lng', 10, 7);

            $table->decimal('weight_jumlah_makanan',   8, 6)->default(0);
            $table->decimal('weight_jarak',            8, 6)->default(0);
            $table->decimal('weight_urgensi_penerima', 8, 6)->default(0);
            $table->decimal('weight_waktu_kadaluarsa', 8, 6)->default(0);
            $table->decimal('weight_kapasitas',        8, 6)->default(0);

            $table->decimal('lambda_max', 10, 6)->nullable();
            $table->decimal('ci_value',   10, 6)->nullable();
            $table->boolean('cr_passed')->default(false);

            $table->json('pcm_matrix')->nullable();

            $table->unsignedInteger('total_donations')->default(0);
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('total_rankings')->default(0);

            $table->json('ai_insights')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribution_sessions');
    }
};