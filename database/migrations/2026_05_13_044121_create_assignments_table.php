<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
    Schema::create('assignments', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('course_name');
        $table->date('deadline');
        $table->integer('total_marks');
        $table->timestamps();
    });
    } 

    
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
