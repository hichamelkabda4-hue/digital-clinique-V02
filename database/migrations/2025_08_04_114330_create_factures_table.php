<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacturesTable extends Migration
{
    public function up()
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->decimal('montant_total', 10, 2);
            $table->date('date');
            $table->unsignedBigInteger('id_soin_dentaire');
            $table->foreign('id_soin_dentaire')->references('id')->on('soin_dentaires')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('factures');
    }
}
