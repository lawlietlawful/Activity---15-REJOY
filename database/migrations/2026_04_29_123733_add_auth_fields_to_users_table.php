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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->after('id');
            $table->string('student_id', 8)->nullable()->after('username');
            $table->string('role')->default('student')->after('password');
        });

        // Backfill existing users so username is always present and unique.
        $users = DB::table('users')->select('id', 'email')->orderBy('id')->get();
        foreach ($users as $u) {
            $fallback = $u->email ? explode('@', $u->email)[0] : ('user' . $u->id);
            $username = $fallback ?: ('user' . $u->id);
            // Ensure uniqueness by appending id.
            $username = $username . '_' . $u->id;

            DB::table('users')->where('id', $u->id)->update([
                'username' => $username,
                'student_id' => null,
                'role' => 'student',
            ]);
        }

        // Set the admin account fields exactly as required.
        DB::table('users')->where('email', 'admin@example.com')->update([
            'username' => 'admin',
            'role' => 'admin',
            'student_id' => null,
        ]);

        // Enforce constraints after backfill.
        DB::statement("ALTER TABLE `users` MODIFY `username` VARCHAR(255) NOT NULL");
        DB::statement("CREATE UNIQUE INDEX `users_username_unique` ON `users` (`username`)");
        DB::statement("CREATE UNIQUE INDEX `users_student_id_unique` ON `users` (`student_id`)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'student_id', 'role']);
        });
    }
};
