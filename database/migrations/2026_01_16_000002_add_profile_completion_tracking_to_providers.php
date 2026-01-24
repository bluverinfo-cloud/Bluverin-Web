<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileCompletionTrackingToProviders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('providers')) {
            Schema::table('providers', function (Blueprint $table) {
                // Only add columns if they don't already exist
                if (!Schema::hasColumn('providers', 'profile_completion')) {
                    $table->json('profile_completion')->nullable()->default(
                        json_encode([
                            'basic_info' => false,
                            'documents' => false,
                            'bank_details' => false,
                            'services' => false,
                            'schedule' => false,
                        ])
                    )->after('is_suspended');
                }
                
                if (!Schema::hasColumn('providers', 'profile_completion_percentage')) {
                    $table->integer('profile_completion_percentage')->default(0)->after('profile_completion');
                }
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
        if (Schema::hasTable('providers')) {
            Schema::table('providers', function (Blueprint $table) {
                if (Schema::hasColumn('providers', 'profile_completion')) {
                    $table->dropColumn('profile_completion');
                }
                if (Schema::hasColumn('providers', 'profile_completion_percentage')) {
                    $table->dropColumn('profile_completion_percentage');
                }
            });
        }
    }
}
