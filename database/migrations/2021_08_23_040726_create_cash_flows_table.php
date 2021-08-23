<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashFlowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('transacted_by');
            $table->bigInteger('billing_id')->nullable();
            $table->bigInteger('subscription_id')->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->string('details')->nullable();
            $table->string('reference_number')->nullable();
            $table->date('date');
            $table->string('type');
            $table->double('debit_amount')->nullable();
            $table->double('credit_amount')->nullable();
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
        Schema::dropIfExists('cash_flows');
    }
}
