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
        Schema::create('extension_complaints', function (Blueprint $table) {
            $table->id();
            $table->text('Agent_id')->nullable();
            $table->text('complainant_name')->nullable();
            $table->text('contact_info')->nullable();
            $table->text('district')->nullable();
            $table->text('tehsil')->nullable();
            $table->text('village')->nullable();
            $table->text('complaint_type')->nullable();
            $table->text('description')->nullable();
            $table->text('comments')->nullable();
            $table->text('officer_name')->nullable();
            $table->text('complain_status')->nullable();
            $table->text('complain_note')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extension_complaints');
    }
};
