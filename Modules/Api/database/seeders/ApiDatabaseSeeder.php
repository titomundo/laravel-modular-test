<?php

namespace Modules\Api\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Api\Models\User;
use Modules\Api\Models\Job;

class ApiDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create();
        Job::factory(30)->create();
    }
}
