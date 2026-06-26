<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_exports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('report_draft_id')->constrained()->cascadeOnDelete();
            $table->string('format', 20);
            $table->string('status', 40)->default('created');
            $table->string('branding', 80);
            $table->string('report_type', 80);
            $table->string('file_path');
            $table->string('file_name');
            $table->string('checksum', 64);
            $table->json('metadata')->nullable();
            $table->timestamp('exported_at')->nullable();
            $table->timestamps();

            $table->index(['case_file_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_exports');
    }
};
