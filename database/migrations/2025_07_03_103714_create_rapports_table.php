<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id(); // ✅ ID entier
            $table->unsignedBigInteger('employe_id'); // Référence vers `employes.id`
            $table->string('type_evenement');
            $table->string('statut')->nullable();
            $table->dateTime('horaire');
            $table->timestamps();

            // 🔗 Relation
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rapports');
    }
};