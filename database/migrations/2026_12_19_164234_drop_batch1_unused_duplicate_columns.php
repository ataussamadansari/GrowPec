<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('colleges') && Schema::hasColumn('colleges', 'admission_process')) {
            Schema::table('colleges', function (Blueprint $table): void {
                $table->dropColumn('admission_process');
            });
        }

        if (Schema::hasTable('college_placement_stats') && Schema::hasColumn('college_placement_stats', 'course')) {
            Schema::table('college_placement_stats', function (Blueprint $table): void {
                $table->dropColumn('course');
            });
        }

        if (Schema::hasTable('users')) {
            $userColumns = array_values(array_filter(
                ['state', 'city'],
                fn (string $column): bool => Schema::hasColumn('users', $column)
            ));

            if ($userColumns !== []) {
                Schema::table('users', function (Blueprint $table) use ($userColumns): void {
                    $table->dropColumn($userColumns);
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('colleges') && ! Schema::hasColumn('colleges', 'admission_process')) {
            Schema::table('colleges', function (Blueprint $table): void {
                $table->longText('admission_process')->nullable()->after('overview');
            });
        }

        if (Schema::hasTable('college_placement_stats') && ! Schema::hasColumn('college_placement_stats', 'course')) {
            Schema::table('college_placement_stats', function (Blueprint $table): void {
                $table->string('course')->nullable()->after('year');
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table): void {
                if (! Schema::hasColumn('users', 'state')) {
                    $table->string('state')->nullable()->after('dob');
                }
                if (! Schema::hasColumn('users', 'city')) {
                    $table->string('city')->nullable()->after('state');
                }
            });
        }
    }
};
