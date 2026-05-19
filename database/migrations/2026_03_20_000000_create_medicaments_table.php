<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->string('Nom_medicament');
            $table->decimal('Dosage', 10,2);
            $table->string('Unite');
            $table->integer('Quantite');
            $table->integer('Jours');
            $table->integer('Comprimes');
            $table->json('Posologie');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('ordonnances');
    }
};
