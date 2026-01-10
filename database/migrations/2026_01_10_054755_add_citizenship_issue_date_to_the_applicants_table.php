<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            if (Schema::hasColumn('applicants', 'blood_group')) {
                $table->dropColumn('blood_group');
            }
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->string('blood_group')->nullable();
            $table->string('citizenship_issue_date')->nullable();
            $table->string('card_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            if (Schema::hasColumn('applicants', 'citizenship_issue_date')) {
                $table->dropColumn('citizenship_issue_date');
            }

            if (Schema::hasColumn('applicants', 'blood_group')) {
                $table->dropColumn('blood_group');
            }

            if (Schema::hasColumn('applicants', 'card_number')) {
                $table->dropColumn('card_number');
            }
        });

        Schema::table('applicants', function (Blueprint $table) {
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'])->nullable();
        });
    }
};
