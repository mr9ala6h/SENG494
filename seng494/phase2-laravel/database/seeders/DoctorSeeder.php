<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['Dr. Sara Al-Harbi', 'General Practice', 'sara@clinic.test', '0500000001'],
            ['Dr. Omar Al-Qahtani', 'Pediatrics', 'omar@clinic.test', '0500000002'],
            ['Dr. Lina Al-Otaibi', 'Dermatology', 'lina@clinic.test', '0500000003'],
            ['Dr. Yousef Al-Ghamdi', 'Cardiology', 'yousef@clinic.test', '0500000004'],
            ['Dr. Maha Al-Dosari', 'Dentistry', 'maha@clinic.test', '0500000005'],
            ['Dr. Faisal Al-Shehri', 'Orthopedics', 'faisal@clinic.test', '0500000006'],
            ['Dr. Abeer Al-Mutairi', 'Ophthalmology', 'abeer@clinic.test', '0500000007'],
            ['Dr. Hassan Al-Zahrani', 'ENT', 'hassan@clinic.test', '0500000008'],
            ['Dr. Nada Al-Anazi', 'Internal Medicine', 'nada@clinic.test', '0500000009'],
            ['Dr. Saad Al-Malki', 'Psychiatry', 'saad@clinic.test', '0500000010'],
        ];

        foreach ($doctors as [$name, $specialty, $email, $phone]) {
            Doctor::create([
                'name' => $name,
                'specialty' => $specialty,
                'email' => $email,
                'phone' => $phone,
                'bio' => "{$name} is a specialist in " . strtolower($specialty) . '.',
            ]);
        }
    }
}
