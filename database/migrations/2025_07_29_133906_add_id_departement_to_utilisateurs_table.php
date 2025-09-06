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
    Schema::table('utilisateurs', function (Blueprint $table) {
        // ✅ Utilise exactement le même type que `departements.id_departement`
        $table->unsignedBigInteger('id_departement')->nullable();
        $table->foreign('id_departement')->references('id_departement')->on('departements')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->dropForeign(['id_departement']);
            $table->dropColumn('id_departement');
        });
    }
};
