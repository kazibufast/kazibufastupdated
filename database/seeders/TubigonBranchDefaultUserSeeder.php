<?php

namespace Database\Seeders;

use App\Models\DataHistory;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class TubigonBranchDefaultUserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $admin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@kazibufastnet.com'],
            [
                'name'              => 'Braiel Tapdasan',
                'username'          => 'kazibu' . User::count(),
                'address'           => 'Bohol',
                'mobile_number'     => '09053042246',
                'password'          => \Hash::make('admin'),
                'user_type'         => 'admin',
                'status'     => 'active',
                'registration_date' => now(),
            ]
        );

        DataHistory::create([
            'type'        => 'user',
            'description' => 'Added or updated ' . $admin->user_type,
            'new_data'    => json_encode($admin),
        ]);

        SystemSetting::updateOrCreate(
            ['id' => 1], 
            ['due_date_notification' => 5]
        );
    }

    {
        $branchDefaultAdminEmail = 'tub.admin@kazibufastnet.com';

        // Ensure branch exists
        $branch = Branch::firstOrCreate(
            ['name' => 'Tubigon Branch'],
        );

        // Check if user already exists for that branch
        $existingUser = User::where('email', $branchDefaultAdminEmail)->first();

        if (!$existingUser) {
            $admin = User::create([
                'name'              => 'Braiel Tapdasan',
                'username'          => 'kazibu' . User::count(),
                'email'             => $branchDefaultAdminEmail,
                'branch_id'         => $branch->id,
                'address'           => 'Bohol',
                'mobile_number'     => '09053042246',
                'password'          => \Hash::make('admin'),
                'user_type'         => 'admin',
                'status'            => 'active',
                'registration_date' => now(),
                
            ]);

            DataHistory::create([
                'type'        => 'user',
                'description' => 'Added or updated ' . $admin->user_type,
                'new_data'    => json_encode($admin),
            ]);

            SystemSetting::updateOrCreate(
                ['id' => 1], 
                ['due_date_notification' => 5]
            );
        }
    }
}
