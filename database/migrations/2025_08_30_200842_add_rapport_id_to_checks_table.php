<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->unsignedBigInteger('rapport_id')->nullable();
            $table->index('rapport_id'); // Pour les performances
        });
    }

    public function down()
    {
        Schema::table('checks', function (Blueprint $table) {
            $table->dropIndex(['rapport_id']);
            $table->dropColumn('rapport_id');
        });
    }
};