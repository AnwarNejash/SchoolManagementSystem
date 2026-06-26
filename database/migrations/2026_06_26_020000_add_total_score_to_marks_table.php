<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marks', function (Blueprint $table): void {
            $table->unsignedSmallInteger('total_score')->default(0)->after('attendance_score');
        });

        DB::table('marks')->update([
            'total_score' => DB::raw('assignment_score + test_score + mid_exam_score + final_exam_score + attendance_score'),
        ]);
    }

    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table): void {
            $table->dropColumn('total_score');
        });
    }
};
