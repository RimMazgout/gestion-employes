<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    if (!Schema::hasTable('responsable_rh')) {
        Schema::create('responsable_rh', function (Blueprint $table) {
            $table->unsignedInteger('id_user')->primary();
            $table->enum('niveau_acces', ['junior', 'senior'])->default('junior');
            $table->timestamps();
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsable_r_h_s');
    }
};
