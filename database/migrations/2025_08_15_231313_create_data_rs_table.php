<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('data_rs', function (Blueprint $table) {
                $table->bigincrements('id');
            $table->string('Nama_rs');
            $table->string('Alamat');
            $table->string('Email');
            $table->string('Telepon');
            $table->timestamps();
            });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_rs');
    }
};
