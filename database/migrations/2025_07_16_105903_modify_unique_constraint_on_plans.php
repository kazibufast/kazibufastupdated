<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyUniqueConstraintOnPlans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('plans', function (Blueprint $table) {
            // Remove the old global unique
            $table->dropUnique(['name']); 
            // Add unique per branch
            $table->unique(['branch_id', 'name']); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropUnique(['branch_id', 'name']);
            $table->unique('name');
        });
    }
}
