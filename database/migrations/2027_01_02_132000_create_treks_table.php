<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the treks table. Each trek belongs to one agency (a user) and one region.
     */
    public function up(): void
    {
        Schema::create('treks', function (Blueprint $table) {
            $table->id();
            // Deleting an agency's account deletes its treks too
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // A region can't be deleted while it still has treks
            $table->foreignId('region_id')->constrained()->restrictOnDelete();
            $table->string('title', 80);
            $table->text('description');
            $table->string('difficulty', 20);
            $table->unsignedTinyInteger('days');
            $table->unsignedInteger('price');
            $table->timestamps();
        });
    }

    /**
     * Drop the treks table.
     */
    public function down(): void
    {
        Schema::dropIfExists('treks');
    }
};
