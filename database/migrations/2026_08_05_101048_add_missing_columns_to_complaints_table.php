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
            if (!Schema::hasColumn('complaints', 'Agent_id')) {
                $table->unsignedBigInteger('Agent_id')->nullable();
            }
            if (!Schema::hasColumn('complaints', 'complain_status')) {
                $table->string('complain_status')->default('pending');
            }
            if (!Schema::hasColumn('complaints', 'complain_note')) {
                $table->text('complain_note')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['Agent_id', 'complain_status', 'complain_note']);
        });
    }
};
