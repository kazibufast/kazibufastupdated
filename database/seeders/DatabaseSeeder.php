<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $admin                      =   new \App\Models\User;
        $admin->name                =   'Braiel Tapdasan';
        $admin->username            =   'kazibu'.\App\Models\User::count();
        $admin->address             =   'Bohol';
        $admin->mobile_number       =   '09053042246';
        $admin->email               =   'admin@kazibufastnet.com';
        $admin->password            =   \Hash::make('admin');
        $admin->user_type           =   'admin';
        $admin->registration_date   =   now();
        $admin->save();

        $data               =   new \App\Models\DataHistory;
        $data->type         =   'user';
        $data->description  =   'Added new ' . $admin->user_type;
        $data->new_data     =   json_encode($admin);
        $data->save();

        $system_setting                         =   new \App\Models\SystemSetting;
        $system_setting->due_date_notification  =   5;
        $system_setting->save();
    }
}
