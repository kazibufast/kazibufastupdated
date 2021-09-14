<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBranchIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('billings', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('job_orders', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('cash_flows', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('commissions', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('data_histories', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('system_settings', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
        });

        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->bigInteger('branch_id')->default(1);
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
            //
        });
    }
}
