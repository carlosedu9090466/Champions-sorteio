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
        Schema::create('partidas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('casa_clube_id');
            $table->unsignedBigInteger('fora_clube_id');
            $table->unsignedBigInteger('id_pote_partida');
            $table->integer('rodada');

            $table->foreign('casa_clube_id')->references('id')->on('clubes')->onDelete('cascade');
            $table->foreign('fora_clube_id')->references('id')->on('clubes')->onDelete('cascade');
            $table->foreign('id_pote_partida')->references('id')->on('potes')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidas');
    }
};
