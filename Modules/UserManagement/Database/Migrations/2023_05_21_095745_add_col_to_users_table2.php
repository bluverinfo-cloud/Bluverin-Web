<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColToUsersTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'login_hit_count')) {
                $table->tinyInteger('login_hit_count')->default('0');
            }
            if (!Schema::hasColumn('users', 'is_temp_blocked')) {
                $table->boolean('is_temp_blocked')->default('0');
            }
            if (!Schema::hasColumn('users', 'temp_block_time')) {
                $table->timestamp('temp_block_time')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('login_hit_count');
            $table->dropColumn('is_temp_blocked');
            $table->dropColumn('temp_block_time');
        });
    }
}
