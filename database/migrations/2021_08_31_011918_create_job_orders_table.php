<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_orders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('subscription_id');
            $table->bigInteger('client_id');
            $table->date('transaction_date');
            $table->date('for_installation_date')->nullable();
            $table->date('installed_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('type')->nullable();
            $table->string('lcp_no')->nullable();
            $table->string('nap_no')->nullable();
            $table->string('port_no')->nullable();
            $table->string('span_no')->nullable();
            $table->string('olt_queue')->nullable();
            $table->string('device_use')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('pppoe_name')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status')->default('pending');
            $table->string('installed_by')->nullable();
            $table->bigInteger('activated_by')->nullable();
            $table->date('activation_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_orders');
    }
}
