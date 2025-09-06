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
       Schema::create('dashboards', function (Blueprint $table) {
        $table->increments('id_dashboard');
        $table->unsignedInteger('id_user');
        $table->date('date_jour');
        $table->time('start_time')->nullable();
        $table->time('duree_pause')->nullable();
        $table->foreign('id_user')->references('id_user')->on('responsable_rh')->onDelete('cascade');
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};
