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
        Schema::create('clubes', function (Blueprint $table) {
            $table->id();
            $table->string('nome',100);
            $table->unsignedBigInteger('pais_id');
            $table->unsignedBigInteger('pote_id');
            
            $table->foreign('pais_id')->references('id')->on('pais')->onDelete('cascade');
            $table->foreign('pote_id')->references('id')->on('potes')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clubes');
    }
};
