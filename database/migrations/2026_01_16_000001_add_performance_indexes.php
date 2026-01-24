<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPerformanceIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Helper to check if index exists
        $indexExists = function($table, $indexName) {
            try {
                $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
                return count($indexes) > 0;
            } catch (\Exception $e) {
                return false;
            }
        };

        // Booking queries (most frequent)
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) use ($indexExists) {
                if (Schema::hasColumn('bookings', 'customer_id') && !$indexExists('bookings', 'bookings_customer_id_index')) {
                    $table->index('customer_id');
                }
                if (Schema::hasColumn('bookings', 'provider_id') && !$indexExists('bookings', 'bookings_provider_id_index')) {
                    $table->index('provider_id');
                }
                if (Schema::hasColumn('bookings', 'booking_status') && !$indexExists('bookings', 'bookings_booking_status_index')) {
                    $table->index('booking_status');
                }
                if (Schema::hasColumn('bookings', 'zone_id') && !$indexExists('bookings', 'bookings_zone_id_index')) {
                    $table->index('zone_id');
                }
                if (Schema::hasColumn('bookings', 'created_at') && !$indexExists('bookings', 'bookings_created_at_index')) {
                    $table->index('created_at');
                }
            });
        }
        
        // Provider queries
        if (Schema::hasTable('providers')) {
            Schema::table('providers', function (Blueprint $table) use ($indexExists) {
                if (Schema::hasColumn('providers', 'zone_id') && !$indexExists('providers', 'providers_zone_id_index')) {
                    $table->index('zone_id');
                }
                if (Schema::hasColumn('providers', 'service_availability') && !$indexExists('providers', 'providers_service_availability_index')) {
                    $table->index('service_availability');
                }
                if (Schema::hasColumn('providers', 'is_suspended') && !$indexExists('providers', 'providers_is_suspended_index')) {
                    $table->index('is_suspended');
                }
                if (Schema::hasColumn('providers', 'is_active') && !$indexExists('providers', 'providers_is_active_index')) {
                    $table->index('is_active');
                }
                if (Schema::hasColumn('providers', 'is_approved') && !$indexExists('providers', 'providers_is_approved_index')) {
                    $table->index('is_approved');
                }
            });
        }
        
        // User authentication queries
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) use ($indexExists) {
                if (Schema::hasColumn('users', 'email') && !$indexExists('users', 'users_email_index')) {
                    $table->index('email');
                }
                if (Schema::hasColumn('users', 'phone') && !$indexExists('users', 'users_phone_index')) {
                    $table->index('phone');
                }
                if (Schema::hasColumn('users', 'user_type') && !$indexExists('users', 'users_user_type_index')) {
                    $table->index('user_type');
                }
            });
        }
        
        // Service lookups
        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) use ($indexExists) {
                if (Schema::hasColumn('services', 'category_id') && !$indexExists('services', 'services_category_id_index')) {
                    $table->index('category_id');
                }
                if (Schema::hasColumn('services', 'is_active') && !$indexExists('services', 'services_is_active_index')) {
                    $table->index('is_active');
                }
            });
        }
        
        // Reviews
        if (Schema::hasTable('reviews')) {
            Schema::table('reviews', function (Blueprint $table) use ($indexExists) {
                if (Schema::hasColumn('reviews', 'provider_id') && !$indexExists('reviews', 'reviews_provider_id_index')) {
                    $table->index('provider_id');
                }
                if (Schema::hasColumn('reviews', 'customer_id') && !$indexExists('reviews', 'reviews_customer_id_index')) {
                    $table->index('customer_id');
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
        // Indexes will be dropped when migrations are rolled back
        // Manual cleanup if needed:
        // ALTER TABLE bookings DROP INDEX bookings_customer_id_index;
    }
}

