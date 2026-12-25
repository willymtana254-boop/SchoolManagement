<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 10)->default('parent');
            $t->string('phone', 15)->nullable();
        });
        DB::table('users')->update(['role' => 'admin']); // existing accounts are yours

        Schema::create('attendances', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->boolean('present');
            $t->timestamps();
            $t->unique(['student_id', 'date']);
        });

        foreach (['teachers', 'expenses', 'notices', 'events'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->softDeletes());
        }
    }
};
