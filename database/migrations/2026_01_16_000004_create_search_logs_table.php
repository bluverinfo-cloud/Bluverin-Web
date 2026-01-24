<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSearchLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('search_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_type')->default('customer'); // customer, provider, admin
            $table->uuid('zone_id');
            $table->string('search_query');
            $table->json('filters')->nullable(); // category, rating, service_availability, etc.
            $table->integer('results_count')->default(0);
            $table->string('sort_by')->nullable();
            $table->timestamps();

            // Indexes for analytics queries
            $table->index(['zone_id', 'created_at']);
            $table->index(['user_type', 'created_at']);
            $table->index(['search_query', 'created_at']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('search_logs');
    }
}
