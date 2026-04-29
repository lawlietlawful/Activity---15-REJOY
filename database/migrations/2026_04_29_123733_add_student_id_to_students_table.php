<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_id', 8)->nullable()->after('id');
        });

        // Backfill existing rows if any (starting at 20260001).
        $rows = DB::table('students')->select('id')->orderBy('id')->get();
        $next = 20260001;
        foreach ($rows as $row) {
            DB::table('students')
                ->where('id', $row->id)
                ->update(['student_id' => (string) $next]);
            $next++;
        }

        // Enforce NOT NULL + UNIQUE after backfill.
        DB::statement("ALTER TABLE `students` MODIFY `student_id` VARCHAR(8) NOT NULL");
        DB::statement("CREATE UNIQUE INDEX `students_student_id_unique` ON `students` (`student_id`)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('student_id');
        });
    }
};
