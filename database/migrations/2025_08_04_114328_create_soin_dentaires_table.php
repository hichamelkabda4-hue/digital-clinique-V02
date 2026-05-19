<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSoinDentairesTable extends Migration
{
    public function up()
    {
        Schema::create('soin_dentaires', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_acte');
            $table->unsignedBigInteger('id_dent')->nullable();
            $table->unsignedBigInteger('id_patient');
            $table->date('date');
            $table->text('remarque')->nullable();
            $table->foreign('id_patient')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('id_acte')->references('id')->on('actes')->onDelete('cascade');
            $table->foreign('id_dent')->references('id')->on('dents')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('soin_dentaires');
    }
}
