<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRenunganTable extends Migration
{

    public function up()
    {
        Schema::create('renungan', function (Blueprint $table) {
            $table->id();
            $table->string('judul_renungan', 35);
            $table->tinyText('deskripsi')->nullable();
            $table->string('file', 35);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('renungan');
    }
}
