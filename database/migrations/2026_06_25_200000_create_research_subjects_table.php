<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->string('subject_key')->index();
            $table->string('role')->nullable();
            $table->string('organization')->nullable();
            $table->text('research_objective');
            $table->string('jurisdiction')->default('CH/EU');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique('case_file_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_subjects');
    }
};
