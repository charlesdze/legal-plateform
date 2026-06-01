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
    Schema::table('case_files', function (Blueprint $table) {
        // On ajoute les colonnes nécessaires si elles n'existent pas
        if (!Schema::hasColumn('case_files', 'client_id')) {
            $table->foreignId('client_id')->after('id')->constrained('users')->onDelete('cascade');
        }
        if (!Schema::hasColumn('case_files', 'user_id')) {
            $table->foreignId('user_id')->after('client_id')->constrained('users')->onDelete('cascade');
        }
        if (!Schema::hasColumn('case_files', 'status')) {
            $table->string('status')->default('en_attente')->after('title');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('case_files', function (Blueprint $table) {
            //
        });
    }
};
