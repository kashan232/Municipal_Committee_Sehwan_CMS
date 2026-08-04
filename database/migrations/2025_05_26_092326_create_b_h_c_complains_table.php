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
        Schema::create('b_h_c_complains', function (Blueprint $table) {
            $table->id();
            $table->text('Agent_id')->nullable();
            $table->text('cnic')->nullable();
            $table->text('note')->nullable();
            $table->text('name')->nullable();
            $table->text('district')->nullable();
            $table->text('tappa')->nullable();
            $table->text('verify_status')->nullable();
            $table->text('reject_reason')->nullable();
            $table->text('field_officer')->nullable();
            $table->text('agri_officer')->nullable();
            $table->text('lro')->nullable();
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
        Schema::dropIfExists('b_h_c_complains');
    }
};
