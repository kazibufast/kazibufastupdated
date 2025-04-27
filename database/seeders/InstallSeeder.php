<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InstallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         // Run individual seeders
         $this->call([
            DatabaseSeeder::class,
            BranchSettingsSeeder::class, 
        ]);
    }
}
