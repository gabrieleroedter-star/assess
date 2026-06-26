<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('background_check_exports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->string('format', 20)->default('pdf');
            $table->string('status', 40)->default('created');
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
        Schema::dropIfExists('background_check_exports');
    }
};
