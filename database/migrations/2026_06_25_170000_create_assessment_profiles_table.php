<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assessment_input_id')->nullable()->constrained()->nullOnDelete();
            $table->string('instrument')->index();
            $table->json('normalized_data');
            $table->decimal('confidence', 3, 2)->default(0.50);
            $table->json('notes');
            $table->timestamps();

            $table->unique(['assessment_input_id', 'instrument']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_profiles');
    }
};
