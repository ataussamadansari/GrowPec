<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('college_courses') || ! Schema::hasColumn('college_courses', 'specialization')) {
            return;
        }

        // Backfill any unlinked specialization strings into specializations table before dropping.
        if (Schema::hasTable('specializations')) {
            $unlinked = DB::table('college_courses')
                ->whereNull('specialization_id')
                ->whereNotNull('specialization')
                ->where('specialization', '!=', '')
                ->get(['id', 'course_id', 'specialization']);

            foreach ($unlinked as $row) {
                $specId = DB::table('specializations')
                    ->where('course_id', $row->course_id)
                    ->where('name', $row->specialization)
                    ->value('id');

                if (! $specId) {
                    $now = now();
                    $specId = DB::table('specializations')->insertGetId([
                        'course_id' => $row->course_id,
                        'name' => $row->specialization,
                        'slug' => Str::slug($row->specialization).'-'.uniqid(),
                        'status' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                DB::table('college_courses')
                    ->where('id', $row->id)
                    ->update(['specialization_id' => $specId]);
            }
        }

        Schema::table('college_courses', function (Blueprint $table): void {
            $table->dropColumn('specialization');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('college_courses') || Schema::hasColumn('college_courses', 'specialization')) {
            return;
        }

        Schema::table('college_courses', function (Blueprint $table): void {
            $table->string('specialization')->nullable()->after('course_id');
        });

        if (Schema::hasTable('specializations')) {
            $rows = DB::table('college_courses')
                ->join('specializations', 'college_courses.specialization_id', '=', 'specializations.id')
                ->select('college_courses.id', 'specializations.name')
                ->get();

            foreach ($rows as $row) {
                DB::table('college_courses')
                    ->where('id', $row->id)
                    ->update(['specialization' => $row->name]);
            }
        }
    }
};
