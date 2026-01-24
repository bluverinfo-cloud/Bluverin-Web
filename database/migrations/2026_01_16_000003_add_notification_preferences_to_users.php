<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotificationPreferencesToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'notification_preferences')) {
                    $table->json('notification_preferences')->nullable()->default(
                        json_encode([
                            'booking_updates' => true,
                            'payment_updates' => true,
                            'promotion_updates' => false,
                            'sms_enabled' => true,
                            'email_enabled' => true,
                            'push_notifications_enabled' => true,
                        ])
                    );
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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'notification_preferences')) {
                    $table->dropColumn('notification_preferences');
                }
            });
        }
    }
}
