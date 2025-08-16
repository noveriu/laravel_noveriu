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
        Schema::create('data_pasien', function (Blueprint $table) {
            $table->bigincrements('id');
            $table->biginteger('id_rs', false)->unsigned();
            $table->string('Nama_pasien');
            $table->string('Alamat');
            $table->string('No_telepon');
            $table->timestamps();
            
            $table->foreign('id_rs')->references('id')->on('data_rs');
           });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pasien');
    }
};
