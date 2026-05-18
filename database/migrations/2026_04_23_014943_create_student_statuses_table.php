<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_statuses', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');

            // 🧠 Dean evaluation system
            $table->enum('discipline_status', ['good', 'warning', 'bad'])->default('good');
            $table->integer('behavior_score')->nullable(); // 0 - 100
            $table->text('behavior_note')->nullable();

            $table->timestamps();

            // Foreign key
            $table->foreign('student_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_statuses');
    }
};