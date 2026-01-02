<?php

use App\Enums\ApplicantStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('full_name_en')->nullable();
            $table->string('full_name_np')->nullable();
            $table->unsignedInteger('srn')->nullable();
            $table->enum('sex', ['male', 'female', 'other'])->nullable();
            $table->integer('age')->nullable();
            $table->string('phone_number')->nullable();
            $table->date('dob_eng')->nullable();
            $table->string('dob_nep')->nullable();
            $table->string('citizenship_number')->nullable();
            $table->string('IdNumber')->nullable();
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])->nullable();

            $table->text('disability_description')->nullable();
            $table->text('daily_effected_description')->nullable();
            $table->json('disability_cause')->nullable();

            $table->boolean('material_used')->default(false);
            $table->text('material_used_description')->nullable();

            $table->boolean('already_material_used')->default(false);
            $table->string('material_used_name')->nullable();
            $table->json('daily_work_without_other_help')->nullable();
            $table->json('daily_work_with_other_help')->nullable();

            $table->string('education_level')->nullable();
            $table->string('current_work')->nullable();
            $table->date('applied_date')->nullable();

            $table->foreignId('disability_type_id')->nullable()->constrained('disability_types')->nullOnDelete();
            $table->foreignId('incapacitated_base_disability_type_id')->nullable()->constrained('disability_types')->nullOnDelete();

            $table->string('status')->default(ApplicantStatus::PENDING->value);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();

            $table->date('approved_date')->nullable();

            $table->unique(['customer_id', 'srn']);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
