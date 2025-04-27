<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchSettings;
use Illuminate\Database\Seeder;

class BranchSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define the settings to insert
        $settings = [
            ['key' => 'MOVIDER_ENABLE', 'value' => 'false'],
            ['key' => 'MOVIDER_API_KEY', 'value' => 'YnW76TCf9cfrB78aqdIwxhUG66ikGg'],
            ['key' => 'MOVIDER_API_SECRET', 'value' => 'T4k4mTJ13BahJQ4cDsxDRagWGC7gDl'],
            ['key' => 'MOVIDER_FROM', 'value' => 'KAZIBUFAST'],
            ['key' => 'MOVIDER_ENABLE_SMS', 'value' => 'false'],
            ['key' => 'SMS_TEST', 'value' => 'false'],
            ['key' => 'MOVIDER_CRON_SMS_ENABLE', 'value' => 'false'],
            ['key' => 'BRANCH_GCASH_NAME', 'value' => 'BRAIEL TAPDASAN'],
            ['key' => 'BRANCH_GCASH', 'value' => '09505358971'],
            ['key' => 'BRANCH_ADDRESS', 'value' => 'Brgy. Potohan(corner Cecile Enterprises), Tubigon'],
            ['key' => 'BRANCH_ASSISTANCE', 'value' => '09505358971 or 09305401449'],
            ['key' => 'TEXTBLAST_ENABLED', 'value' => 'false'],
        ];

        // Get all branch IDs
        $branches = Branch::pluck('id');

        // Loop through all branches and insert settings for each branch
        foreach ($branches as $branchId) {
            foreach ($settings as $setting) {
                BranchSettings::updateOrCreate(
                    ['branch_id' => $branchId, 'key' => $setting['key']], // Unique by branch_id and key
                    ['value' => $setting['value']] // Set the value for each key
                );
            }
        }
    }
}
