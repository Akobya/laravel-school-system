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
        Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('course_name');
    $table->string('course_code')->unique();
    $table->integer('credit_hour')->default(3);
    $table->integer('level'); 
    $table->string('batch')->nullable(); // Just put it here
    $table->text('description')->nullable();
    
    $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
    $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
