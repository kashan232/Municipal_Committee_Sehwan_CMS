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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->text('name')->nullable();
            $table->text('father_name')->nullable();
            $table->text('district_id')->nullable();
            $table->text('taluka_id')->nullable();
            $table->text('tappa')->nullable();
            $table->text('cnic')->nullable();
            $table->text('phone')->nullable();
            $table->longText('problem_ids')->nullable();
            $table->longText('district_issue')->nullable();
            $table->longText('cnic_issue')->nullable();
            $table->longText('bank_issue')->nullable();
            $table->longText('formsvn_issue')->nullable();
            $table->text('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
