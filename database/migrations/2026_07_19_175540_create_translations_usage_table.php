<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translation_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // voice, text
            $table->integer('used')->default(0);
            $table->integer('limit')->default(0); // 0 = ilimitado
            $table->date('reset_date')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'type']);
            $table->index(['user_id', 'type', 'used']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translation_usage');
    }
};