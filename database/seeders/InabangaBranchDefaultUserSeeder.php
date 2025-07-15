<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\DataHistory;
use App\Models\SystemSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class InabangaBranchDefaultUserSeeder extends Seeder
{
     /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branchDefaultAdminEmail = 'inb.admin@kazibufastnet.com';

        // Ensure branch exists
        $branch = Branch::firstOrCreate(
            ['name' => 'Inabanga Branch'],
        );

        // Check if user already exists for that branch
        $existingUser = User::where('email', $branchDefaultAdminEmail)->first();

        if (!$existingUser) {
            $admin = User::create([
                'name'       => 'Flory Jhul Manliguez',
                'username'   => 'kazibu'.Carbon::now()->format('ymdhis'),
                'address'           => 'Bohol',
                'mobile_number'     => '09686955856',
                'email'      => $branchDefaultAdminEmail,
                'password'   => \Hash::make('kazibu'),
                'user_type'  => 'admin',             
                'branch_id'  => $branch->id,
                'status'     => 'active',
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
