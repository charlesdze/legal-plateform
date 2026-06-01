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
    Schema::create('case_files', function (Blueprint $table) {
        $table->id();
        $table->string('reference')->unique(); // La colonne manquante
        $table->string('title');
        $table->text('description')->nullable();
        $table->foreignId('client_id')->constrained('users');
        $table->foreignId('user_id')->constrained('users');
        $table->string('status')->default('en_attente');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_files');
    }
};
