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
        Schema::create('entradas', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
<<<<<<< HEAD:database/migrations/2026_11_26_232539_create_entradas_table.php
            $table->decimal('valor', 10, 2);
            $table->enum('tipo', ['mensal', 'unica']);
            $table->boolean('ativa')->default(true);
=======
            $table->decimal('valor', 12, 2);
            $table->enum('tipo', ['fixa', 'variavel']);
            $table->date('data');
>>>>>>> 3b89570ca8eee5e1258566af0dde96fe697a48a0:database/migrations/2026_11_23_225048_create_entrada_table.php
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entradas');
    }
};
