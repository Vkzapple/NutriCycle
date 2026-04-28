<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipients', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);                        
            $table->string('pic_name', 100)->nullable();        
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->enum('jenis_penerima', [
                'Panti Asuhan',
                'Panti Jompo',
                'Rumah Singgah',
                'Komunitas',
                'Masjid/Mushola',
                'Posyandu',
                'Lainnya',
            ])->default('Lainnya');

            $table->unsignedTinyInteger('urgensi_penerima')->default(3);  
            $table->unsignedTinyInteger('kapasitas')->default(3);        

            $table->unsignedSmallInteger('jumlah_penerima')->default(0);  
            $table->text('catatan')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipients');
        Schema::dropIfExists('recipients');
    }
};