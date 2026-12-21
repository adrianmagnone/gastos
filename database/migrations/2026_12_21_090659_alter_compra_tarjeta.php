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
        Schema::table('compras_tarjetas', function (Blueprint $table) {
            $table->integer('tipo')->nullable()->default(1)->index();
            $table->integer('estado')->nullable()->default(1)->index();
            $table->date('fechaCancelacion')->nullable();
            $table->string('motivoCancelacion')->nullable();
        });

        DB::statement("UPDATE compras_tarjetas SET tipo = 1");
        DB::statement("UPDATE compras_tarjetas SET estado = 1");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('compras_tarjetas', function (Blueprint $table) {
            $table->dropColumns(['tipo', 'estado', 'fechaCancelacion', 'motivoCancelacion']);
        });
    }
};
