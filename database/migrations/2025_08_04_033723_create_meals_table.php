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
        Schema::create('meals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('protein_id')->constrained('proteins')->onDelete('cascade');
            $table->string('name');
            $table->enum('note_type', ['text', 'link'])->default('text');
            $table->text('note')->nullable();
            $table->string('link')->nullable();
            $table->enum('day_type',['All Days','Sunday to Thursday','Friday to Saturday'])->default('All Days');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
