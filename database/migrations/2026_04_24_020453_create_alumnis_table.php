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
      Schema::create('alumnis', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id');

    $table->string('job_title')->nullable();
    $table->string('company_name')->nullable();
    $table->string('location')->nullable();
    $table->text('bio')->nullable();

    $table->enum('coc_pass', ['pass', 'fail'])->nullable();
    $table->enum('job_status', ['yes', 'no'])->nullable();
    $table->enum('current_status', ['worker', 'student', 'both'])->nullable();

    $table->json('album')->nullable();

    $table->string('object_title')->nullable();
    $table->string('location_coordinates')->nullable();

    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
