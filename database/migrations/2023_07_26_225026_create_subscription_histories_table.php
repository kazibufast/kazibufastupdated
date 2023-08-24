<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscription_histories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->bigInteger('plan_id');
            $table->bigInteger('subscription_id');
            $table->bigInteger('transacted_by')->nullable();
            $table->date('transaction_date');
            $table->double('fee', 15, 2);
            $table->double('penalty', 15, 2);
            $table->double('amount_paid', 15, 2);
            $table->string('payment_mode')->nullable();
            $table->string('status')->default('active');
            $table->string('remarks')->nullable();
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
        Schema::dropIfExists('subscription_histories');
    }
}
