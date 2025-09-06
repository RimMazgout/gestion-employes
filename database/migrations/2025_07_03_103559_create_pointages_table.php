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
        
        Schema::create('pointages', function (Blueprint $table) {
            $table->increments('id_pointage');
            $table->unsignedInteger('id_user');
            $table->enum('type_evenement', ['entrée', 'sortie', 'pause_début', 'pause_fin']);
            $table->dateTime('horaire');
            $table->enum('statut', ['à temps', 'retard'])->nullable();
            $table->foreign('id_user')->references('id_user')->on('utilisateurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};
