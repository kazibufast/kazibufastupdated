<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('billings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->bigInteger('plan_id');
            $table->bigInteger('subscription_id');
            $table->bigInteger('transacted_by')->nullable();
            $table->string('reference_number')->nullable();
            $table->string('transaction_number')->nullable();
            $table->date('due_date');
            $table->date('payment_date')->nullable();
            $table->date('statement_date')->nullable();
            $table->double('original_amount', 15, 2);
            $table->double('prev_balance', 15, 2);
            $table->double('amount_due', 15, 2);
            $table->double('amount_paid', 15, 2)->nullable();
            $table->double('balance', 15, 2)->defualt(0);
            $table->string('status')->default('unpaid');
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('billings');
    }
}
