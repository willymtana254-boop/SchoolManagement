<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table( 'students',function(Blueprint $t){
            $t->string( 'gender',6)->nullable();
        });

        Schema::create('teachers', function(Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone',15);
            $t->string('subject');
            $t->timestamps();
        });

        Schema::create('expenses', function(Blueprint $t) {
            $t->id();
            $t->string('description');
            $t->unsignedInteger('amount');
            $t->date('spent_on');
            $t->timestamps();
        });

        Schema::create('notices', function (Blueprint $t){
            $t->id();
            $t->string('title');
            $t->timestamps();
        });

        Schema::create('events', function(Blueprint $t){
            $t->id();
            $t->string('title');
            $t->date('event_date');
            $t->timestamps();
        });
    }
        public function down(): void
        {
          Schema::dropIfExists('events');
          Schema::dropIfExists('notices');
          Schema::dropIfExists('expenses');
          Schema::dropIfExits('teachers');
          Schema::table('students',function(Blueprint $t){
               $t->dropColumn('gender');
          });

        }
};
