<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('colleges') && Schema::hasColumn('colleges', 'scholarship_info')) {
            Schema::table('colleges', function (Blueprint $table): void {
                $table->dropColumn('scholarship_info');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('colleges') && ! Schema::hasColumn('colleges', 'scholarship_info')) {
            Schema::table('colleges', function (Blueprint $table): void {
                $table->longText('scholarship_info')->nullable()->after('overview');
            });
        }
    }
};
