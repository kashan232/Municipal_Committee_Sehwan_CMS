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
        Schema::create('registration_inquiries', function (Blueprint $table) {
            $table->id();
            $table->text('Agent_id')->nullable();
            $table->text('contact_number')->nullable();
            $table->text('cnic')->nullable();
            $table->text('district')->nullable();
            $table->text('name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_inquiries');
    }
};
