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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('lawyer_id')->constrained('lawyer_profiles')->onDelete('cascade');
        $table->datetime('appointment_date');
        $table->integer('duration')->default(30); // Durée en minutes
        $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
        $table->boolean('is_paid')->default(false);
        $table->text('client_notes')->nullable();
        $table->string('meeting_link')->nullable(); // Lien de visio-conférence
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
