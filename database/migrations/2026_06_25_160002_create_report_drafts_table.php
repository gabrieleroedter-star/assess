<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_drafts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('draft');
            $table->string('readiness')->default('incomplete')->index();
            $table->json('detected_instruments');
            $table->json('missing_inputs');
            $table->json('sections');
            $table->json('assumptions');
            $table->json('warnings');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_drafts');
    }
};
