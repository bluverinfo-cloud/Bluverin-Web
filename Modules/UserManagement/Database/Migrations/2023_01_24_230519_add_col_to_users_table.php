<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

if (!class_exists('AddColToUsersTable')) {
    class AddColToUsersTable extends Migration
    {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add columns only if they do not already exist (safe to run multiple times)
        if (!Schema::hasColumn('users', 'wallet_balance')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('wallet_balance', 24, 3)->default(0);
            });
        }

        if (!Schema::hasColumn('users', 'loyalty_point')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('loyalty_point', 24, 3)->default(0);
            });
        }

        if (!Schema::hasColumn('users', 'ref_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('ref_code', 50)->nullable();
            });
        }

        if (!Schema::hasColumn('users', 'referred_by')) {
            Schema::table('users', function (Blueprint $table) {
                $table->uuid('referred_by')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('wallet_balance');
            $table->dropColumn('loyalty_point');
            $table->dropColumn('ref_code');
            $table->dropColumn('referred_by');
        });
    }
    }
}
