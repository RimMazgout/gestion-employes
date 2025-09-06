<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('email');
            $table->string('role');
            $table->string('source_id');
            $table->string('source_type');
            $table->timestamps();
        });

        Schema::table('employes', function (Blueprint $table) {
            $table->unique(['source_type', 'source_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('employes');
    }
};