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
            $table->string('phone')->nullable()->change();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->cascadeOnDelete();
        });

        $users = DB::table('users')
            ->where('role', '<>', 'admin')
            ->get(['id', 'name', 'email', 'created_at', 'updated_at']);

        foreach ($users as $user) {
            $existingStudent = DB::table('students')
                ->where('email', $user->email)
                ->first(['id']);

            if ($existingStudent !== null) {
                DB::table('students')
                    ->where('id', $existingStudent->id)
                    ->update(['user_id' => $user->id]);

                continue;
            }

            DB::table('students')->insert([
                'name' => $user->name,
                'email' => $user->email,
                'phone' => null,
                'user_id' => $user->id,
                'created_at' => $user->created_at ?? now(),
                'updated_at' => $user->updated_at ?? now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('students')->whereNull('phone')->delete();

        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id']);
            $table->dropColumn('user_id');
            $table->string('phone')->change();
        });
    }
};
