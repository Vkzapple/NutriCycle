<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel donasi makanan — input utama dari restoran.
 * Setiap record = 1 batch makanan yang siap didistribusikan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_donations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('restaurant_id')
                  ->constrained('restaurants')
                  ->cascadeOnDelete();

            $table->string('name', 150);                          
            $table->string('jenis_makanan', 100)->nullable();     

            $table->decimal('jumlah_makanan', 8, 2);              
            $table->unsignedSmallInteger('waktu_kadaluarsa');      

            $table->timestamp('expired_at')->nullable();           
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();                   

            $table->enum('status', [
                'tersedia',  
                'dijadwalkan',  
                'disalurkan',   
                'kadaluarsa',   
            ])->default('tersedia');

            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_donations');
    }
};  