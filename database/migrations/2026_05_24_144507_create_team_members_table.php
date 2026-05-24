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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');         // Specialist's Name
            $table->string('role');         // e.g., "Lead Bridal Makeup Specialist", "Senior Aesthetic Consultant"
            $table->text('bio');            // A brief professional summary
            $table->string('image_path')->nullable(); // For uploading profile pictures later
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
