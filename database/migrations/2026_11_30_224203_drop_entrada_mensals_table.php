<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('entrada_mensals');
    }

    public function down(): void
    {
        // A tabela não será recriada automaticamente.
    }
};
