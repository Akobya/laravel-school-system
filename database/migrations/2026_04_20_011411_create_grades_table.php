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
        Schema::create('grades', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The Student
        $table->foreignId('department_id')->constrained();               // The Department
        $table->string('subject_name');                                  // e.g., "Web Dev 101"
        $table->integer('score');                                        // e.g., 85
        $table->string('remarks')->nullable();                           // e.g., "Excellent"
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
