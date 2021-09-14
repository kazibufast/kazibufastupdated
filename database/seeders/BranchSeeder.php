<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $branch1        =   new \App\Models\Branch;
        $branch1->name  =   'Tubigon Branch';
        $branch1->save();

        $branch2        =   new \App\Models\Branch;
        $branch2->name  =   'San Miguel Branch';
        $branch2->save();
    }
}
