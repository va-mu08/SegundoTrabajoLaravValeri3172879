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
        Schema::create('quadratic_formulas', function (Blueprint $table) {
           $table->id();
           $table->double('a', 8, 2);
           $table->double('b', 8, 2);
           $table->double('c', 8, 2);
           $table->double('x1', 8, 2);
           $table->double('x2', 8, 2);
           $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};

