<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_progresses', function (Blueprint $table) {
            $table->id();
            $table->string('person');
            $table->date('week_of')->nullable();
            $table->unsignedInteger('percent')->default(0);
            $table->text('standup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_progresses');
    }
};
