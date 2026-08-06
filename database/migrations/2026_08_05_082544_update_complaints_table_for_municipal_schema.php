<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Drop old BHC specific columns if they exist
            if (Schema::hasColumn('complaints', 'tappa')) $table->dropColumn('tappa');
            if (Schema::hasColumn('complaints', 'problem_ids')) $table->dropColumn('problem_ids');
            if (Schema::hasColumn('complaints', 'district_issue')) $table->dropColumn('district_issue');
            if (Schema::hasColumn('complaints', 'cnic_issue')) $table->dropColumn('cnic_issue');
            if (Schema::hasColumn('complaints', 'bank_issue')) $table->dropColumn('bank_issue');
            if (Schema::hasColumn('complaints', 'formsvn_issue')) $table->dropColumn('formsvn_issue');

            // Add new Municipal specific columns
            if (!Schema::hasColumn('complaints', 'uc_id')) $table->string('uc_id')->nullable();
            if (!Schema::hasColumn('complaints', 'complaint_type')) $table->string('complaint_type')->nullable();
            if (!Schema::hasColumn('complaints', 'other_complaint_type')) $table->string('other_complaint_type')->nullable();
            if (!Schema::hasColumn('complaints', 'description')) $table->text('description')->nullable();
            if (!Schema::hasColumn('complaints', 'attachment')) $table->string('attachment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->string('tappa')->nullable();
            $table->longText('problem_ids')->nullable();
            $table->longText('district_issue')->nullable();
            $table->longText('cnic_issue')->nullable();
            $table->longText('bank_issue')->nullable();
            $table->longText('formsvn_issue')->nullable();

            $table->dropColumn(['uc_id', 'complaint_type', 'other_complaint_type', 'description', 'attachment']);
        });
    }
};
