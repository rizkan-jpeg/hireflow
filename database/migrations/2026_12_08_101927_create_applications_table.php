<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('phone');
            $table->string('portfolio_url')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->unsignedInteger('expected_salary')->nullable();
            $table->text('cover_letter');
            $table->string('stage')->default('applied');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->dateTime('interview_at')->nullable();
            $table->timestamps();
            $table->unique(['vacancy_id', 'user_id']);
        });

        Schema::create('application_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->string('stage')->nullable();
            $table->text('note');
            $table->boolean('internal')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_events');
        Schema::dropIfExists('applications');
    }
};
