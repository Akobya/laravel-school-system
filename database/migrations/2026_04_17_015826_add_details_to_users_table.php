<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('badge_id')->unique();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('photo')->nullable();
        $table->string('password');
        $table->string('role'); 
        $table->string('sex');             // M or F
        $table->date('birth_date');        // Official Birthday
        $table->year('batch')->nullable();             // e.g., 2025
        $table->string('status'); 
        $table->string('level')->nullable();
        $table->unsignedBigInteger('department_id')->nullable();
        $table->string('phone')->nullable();
        $table->boolean('onSchool')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('users');
}
};
