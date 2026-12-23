<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->unsignedBigInteger('fee');
            $t->timestamps();
        });

        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('admission_no')->unique();
            $t->string('name');
            $t->foreignId('school_class_id')->constrained()->restrictOnDelete();
            $t->string('guardian_phone', 15);
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->restrictOnDelete();
            $t->unsignedInteger('amount');
            $t->string('reference')->unique();
            $t->timestamps();
        });

        Schema::create('marks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->string('subject');
            $t->string('exam');
            $t->unsignedTinyInteger('score');
            $t->timestamps();
            $t->unique(['student_id', 'subject', 'exam']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('school_classes');
    }
};
