<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the regions table.
     */
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('description', 300);
            $table->string('main_stop', 40);
            $table->unsignedSmallInteger('altitude');
            $table->unsignedTinyInteger('min_days');
            $table->unsignedTinyInteger('max_days');
            $table->timestamps();
        });
    }

    /**
     * Drop the regions table.
     */
    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
