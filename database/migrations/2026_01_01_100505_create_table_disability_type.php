<?php

use App\Enums\DisabilityTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('disability_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_nepali');
            $table->string('name_english');
            $table->string('severity_name_nepali')->nullable();
            $table->string('severity_name_english')->nullable();
            $table->string('points')->nullable();
            $table->string('color', 20)->nullable();
            $table->enum('type', DisabilityTypeEnum::values());
            $table->foreignId('parent_disability_type_id')->nullable()->constrained('disability_types')->nullOnDelete();
            $table->foreignId('base_disability_type_id')->nullable()->constrained('disability_types')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('type');
            $table->index('parent_disability_type_id');
            $table->index('base_disability_type_id');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disability_type');
    }
};
