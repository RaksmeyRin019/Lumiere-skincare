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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('receipt_path')->nullable();

            $table->timestamp('receipt_submitted_at')->nullable();

            $table->foreignId('verified_by')->nullable();

            $table->timestamp('verified_at')->nullable();

            $table->text('rejection_reason')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');

            $table->dropColumn([
                'receipt_path',
                'receipt_submitted_at',
                'verified_at',
                'rejection_reason',
            ]);
        });
    }
};
