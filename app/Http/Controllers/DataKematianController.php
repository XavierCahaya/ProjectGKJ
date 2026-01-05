<?php

namespace App\Http\Controllers;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('data_kematian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jemaat_id')->constrained('data_jemaat')->onDelete('cascade');
            $table->date('tanggal_meninggal');
            $table->string('alasan_kematian')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_kematian');
    }
};

