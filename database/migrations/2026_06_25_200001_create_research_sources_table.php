<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_sources', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('research_subject_id')->constrained()->cascadeOnDelete();
            $table->string('url', 2048)->nullable();
            $table->string('title');
            $table->string('publisher')->nullable();
            $table->date('published_at')->nullable();
            $table->timestamp('retrieved_at')->nullable();
            $table->string('source_category')->default('manual')->index();
            $table->string('credibility')->default('medium')->index();
            $table->text('excerpt')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_sources');
    }
};
