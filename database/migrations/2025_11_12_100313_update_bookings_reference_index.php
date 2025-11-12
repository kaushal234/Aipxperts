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
        Schema::table('bookings', function (Blueprint $table) {
            // Drop the unique index on reference to allow grouping multiple seats under one reference
            try {
                $table->dropUnique('bookings_reference_unique');
            } catch (\Throwable $e) {
                // Fallback if the index name differs on some DBs
                try {
                    $table->dropUnique(['reference']);
                } catch (\Throwable $ignored) {
                }
            }

            // Add a normal index for fast lookups
            $table->index('reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
                // Remove the normal index
                try {
                    $table->dropIndex(['reference']);
                } catch (\Throwable $ignored) {
                }

                // Restore the unique constraint
                $table->unique('reference');
        });
    }
};
