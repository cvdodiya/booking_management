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
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->unsignedSmallInteger('duration'); // in minutes, 10 to 120
            $table->decimal('price', 10, 2); // USD
            $table->softDeletes();
            $table->timestamps();

            $table->index('title');
            $table->index('duration');
            $table->index('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
