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
    if (\Illuminate\Support\Facades\Schema::hasTable('users')) {
        \Illuminate\Support\Facades\Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(0);
            }
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'is_active')) {
        \Illuminate\Support\Facades\Schema::table('users', function ($table) {
            $table->dropColumn('is_active');
        });
    }
}
};