<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->dropColumn('employe_id');
            $table->string('employe_id', 36)->nullable();
        });
    }

    public function down()
    {
        Schema::table('rapports', function (Blueprint $table) {
            $table->dropColumn('employe_id');
            $table->unsignedBigInteger('employe_id')->nullable();
        });
    }
};