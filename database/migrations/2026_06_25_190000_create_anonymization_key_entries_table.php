<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anonymization_key_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('case_file_id')->constrained()->cascadeOnDelete();
            $table->string('entity_type', 40);
            $table->text('original_value');
            $table->string('replacement_value', 120);
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['case_file_id', 'entity_type']);
            $table->unique(['case_file_id', 'replacement_value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anonymization_key_entries');
    }
};
