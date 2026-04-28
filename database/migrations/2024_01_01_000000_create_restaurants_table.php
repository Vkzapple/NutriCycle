<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel restoran/donatur makanan.
 * Setiap restoran bisa membuat banyak donasi makanan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);                        
            $table->string('owner_name', 100)->nullable();     
            $table->string('phone', 20)->nullable();           
            $table->string('email', 100)->nullable()->unique();
            $table->text('address')->nullable();               
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('jenis_usaha', 100)->nullable();   
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->string('source_file')->nullable();        
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};