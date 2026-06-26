<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_findings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('research_source_id')->constrained()->cascadeOnDelete();
            $table->string('finding_type')->default('fact')->index();
            $table->text('statement');
            $table->string('fact_or_opinion')->default('fact')->index();
            $table->string('credibility')->default('medium')->index();
            $table->string('confidence')->default('medium')->index();
            $table->string('risk_level')->default('medium')->index();
            $table->boolean('requires_clarification')->default(false)->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_findings');
    }
};
