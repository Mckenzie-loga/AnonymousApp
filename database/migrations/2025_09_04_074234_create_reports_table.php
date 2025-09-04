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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Report title
            $table->text('description'); // Report description
            $table->enum('status', ['pending', 'success'])->default('pending'); // Report status
            $table->timestamps();
        });

        // Add surname column to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->after('name')->default(''); // default to avoid NOT NULL errors
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop reports table
        Schema::dropIfExists('reports');

        // Remove surname column from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('surname');
        });
    }
};