<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Primero eliminar la restricción unique existente
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        // ✅ Crear una nueva restricción unique que incluya deleted_at
        // Esto permite emails duplicados solo si uno de ellos está eliminado
        Schema::table('users', function (Blueprint $table) {
            $table->unique(['email', 'deleted_at']);
        });
    }

    public function down(): void
    {
        // ✅ Revertir los cambios
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email', 'deleted_at']);
            $table->unique(['email']);
        });
    }
};