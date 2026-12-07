<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_requests', function (Blueprint $table) {
            $table->id();
            $table->string('token_hash', 64)->unique();
            $table->string('name');
            $table->string('institution');
            $table->string('topic');
            $table->string('province');
            $table->string('location')->nullable();
            $table->text('question');
            $table->text('objectives');
            $table->string('status')->default('Recibida');
            $table->longText('draft')->nullable();
            $table->longText('approved_report')->nullable();
            $table->string('model')->nullable();
            $table->foreignId('reviewer_id')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->unsignedInteger('revision')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_requests');
    }
};
