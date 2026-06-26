<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_files', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('subject_key')->index();
            $table->string('role');
            $table->string('organization');
            $table->string('branding')->default('slup');
            $table->string('report_type')->default('selection');
            $table->string('status')->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_files');
    }
};
