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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('foto');
            // telefone string porque não quero que em circustância alguma o banco de dados entenda ele como número ou um campo apto
            // para realizar operações aritiméticas 
            $table->string('telefone');
            $table->string('email');
            $table->string('senha');
            $table->string('morada');
            $table->string('especialidade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
