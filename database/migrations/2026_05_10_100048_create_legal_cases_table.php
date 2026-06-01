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
    Schema::create('legal_cases', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('lawyer_id')->constrained('lawyer_profiles')->onDelete('cascade');
        $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
        $table->enum('status', ['open', 'closed', 'archived'])->default('open');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
