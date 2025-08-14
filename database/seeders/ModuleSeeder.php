<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            // TOP LEVEL
            ['name' => 'Dashboard', 'slug' => 'dashboard'],

            // OFFICIAL LOCATION MASTER
            ['name' => 'Official Location', 'slug' => 'official_location'],
            ['name' => 'District', 'slug' => 'district', 'parent_slug' => 'official_location'],
            ['name' => 'Project / CDPO', 'slug' => 'project_cdpo', 'parent_slug' => 'official_location'],
            ['name' => 'Supervisor', 'slug' => 'supervisor', 'parent_slug' => 'official_location'],
            ['name' => 'AWC Workers', 'slug' => 'awc_workers', 'parent_slug' => 'official_location'],
            ['name' => 'AWC', 'slug' => 'awc', 'parent_slug' => 'official_location'],

            // MASTER AND SETUP
            ['name' => 'Master and Setup', 'slug' => 'master_setup'],
            ['name' => 'Beneficery Master', 'slug' => 'beneficery', 'parent_slug' => 'master_setup'],
            ['name' => 'Activity List', 'slug' => 'activity', 'parent_slug' => 'master_setup'],

            // USER ACCESS MANAGEMENT
            ['name' => 'User Access Management', 'slug' => 'user_access'],
            ['name' => 'Roles', 'slug' => 'roles', 'parent_slug' => 'user_access'],
            ['name' => 'Users', 'slug' => 'users', 'parent_slug' => 'user_access'],

            // BENEFICIARY MANAGEMENT
            ['name' => 'Beneficiary Management', 'slug' => 'beneficiary'],
            ['name' => 'Beneficiary Count Details (CDPO)', 'slug' => 'beneficiary_count', 'parent_slug' => 'beneficiary'],
            ['name' => 'Beneficiary Category', 'slug' => 'beneficiary_category', 'parent_slug' => 'beneficiary'],
            ['name' => 'Demand Request (CDPO)', 'slug' => 'demand_request', 'parent_slug' => 'beneficiary'],

            // SINGULAR LINKS
            ['name' => 'Supplier Master', 'slug' => 'supplier'],
            ['name' => 'Request Demand', 'slug' => 'demand'],

            // OTHERS
            ['name' => 'Settings', 'slug' => 'settings'],
            ['name' => 'Reports', 'slug' => 'reports'],
        ];

        foreach ($modules as $module) {


            DB::table('modules')->updateOrInsert(
                ['slug' => $module['slug']],
                [
                    'name' => $module['name'],

                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }
}
