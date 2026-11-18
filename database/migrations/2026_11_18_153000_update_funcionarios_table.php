<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('funcionarios', function (Blueprint $table): void {
            $table->dropForeign(['usuario_id']);
            $table->unsignedBigInteger('usuario_id')->nullable()->change();
            $table->string('tipo', 255)->nullable()->change();
            $table->string('cargo', 100)->default('Não informado');
        });
    }

    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table): void {
            $table->dropColumn('cargo');
            $table->foreign('usuario_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
