<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {

            $table->id();

            $table->string('fee_name');

            $table->decimal('amount', 10, 2);

            $table->string('grade_level');

            $table->string('school_year');

            $table->string('semester');

            $table->enum('category', ['Mandatory', 'Optional']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};