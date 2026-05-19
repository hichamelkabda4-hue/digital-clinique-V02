<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRendezVousTable extends Migration
{
    public function up()
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_patient')->nullable();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->date('date');
            $table->unsignedBigInteger('id_time');
            $table->unsignedBigInteger('id_acte');
            $table->enum('statut', ['en attente', 'confirmé', 'annulé'])    ->default('en attente');
            $table->timestamps();

            $table->foreign('id_time')->references('id')->on('times')->onDelete('cascade');
            $table->foreign('id_acte')->references('id')->on('actes')->onDelete('cascade');
            $table->foreign('id_patient')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rendez_vous');
    }
}
