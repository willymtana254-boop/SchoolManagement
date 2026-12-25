<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::firstOrCreate(['email' => 'admin@school.test'], [
            'name' => 'Admin',
            'password' => Hash::make('ChangeMe123!'),
            'role' => 'admin',
        ]);
        SchoolClass::firstOrCreate(['name' => 'Grade 7'], ['fee' => 30000]);
        SchoolClass::firstOrCreate(['name' => 'Grade 8'], ['fee' => 32000]);
    }
}
