<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resident;

class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        Resident::create([
            'full_name' => 'Juan Dela Cruz',
            'address' => '123 Barangay Street, Manila',
            'birthdate' => '1990-05-20',
            'civil_status' => 'Single',
            'email' => 'juan.delacruz@example.com',
        ]);

        Resident::create([
            'full_name' => 'Maria Santos',
            'address' => '456 Barangay Avenue, Manila',
            'birthdate' => '1985-08-15',
            'civil_status' => 'Married',
            'email' => 'maria.santos@example.com',
        ]);
    }
}
