<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Supprime la foreign key
        Schema::table('rapports', function (Blueprint $table) {
            $table->dropForeign(['employe_id']);
        });

        // 2. Change le type de colonne
        Schema::table('rapports', function (Blueprint $table) {
            // Supprime la colonne
            $table->dropColumn('employe_id');

            // Recrée-la en VARCHAR(36)
            $table->string('employe_id', 36)->nullable();
        });

        // 3. Réajoute un index (optionnel)
        Schema::table('rapports', function (Blueprint $table) {
            $table->index('employe_id');
        });
    }

    public function down()
    {
        Schema::table('rapports', function (Blueprint $table) {
            // Supprime l'index et la colonne
            $table->dropIndex(['employe_id']);
            $table->dropColumn('employe_id');

            // Recrée comme unsignedBigInteger
            $table->unsignedBigInteger('employe_id')->nullable();
            
            // Recrée la foreign key
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('set null');
        });
    }
};