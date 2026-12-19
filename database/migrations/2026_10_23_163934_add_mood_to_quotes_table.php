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
        Schema::table('quotes', function (Blueprint $table) {
            // Quotes shared before chapters existed land in "Wisdom" (SRS v1.3 constraints).
            $table->string('mood', 20)->default('wisdom')->after('content');
            $table->index(['mood', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropIndex(['mood', 'created_at']);
            $table->dropColumn('mood');
        });
    }
};
