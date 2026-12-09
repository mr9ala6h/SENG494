<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data with no Faker, so seeding also works on a host
 * where dev packages are not installed.
 *
 * Demo logins (change them before deploying):
 *   admin@clinic.test / password   (admin)
 *   user@clinic.test  / password   (user)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User([
            'name' => 'Clinic Admin',
            'email' => 'admin@clinic.test',
            'password' => Hash::make('password'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at = now();
        $admin->save();

        $user = new User([
            'name' => 'Demo Patient',
            'email' => 'user@clinic.test',
            'password' => Hash::make('password'),
        ]);
        $user->email_verified_at = now();
        $user->save();

        $this->call(DoctorSeeder::class);

        // Spread a few bookings over the next days without clashing slots.
        $patients = [
            ['Ahmed Saleh', '0551111111', 'Annual check-up'],
            ['Noura Fahad', '0552222222', 'Child vaccination'],
            ['Khalid Nasser', '0553333333', 'Skin rash'],
            ['Reem Abdullah', '0554444444', 'Follow-up visit'],
            ['Fahad Turki', '0555555555', 'Back pain'],
            ['Huda Majed', '0556666666', 'Allergy test'],
        ];
        $times = ['09:00', '10:30', '13:00'];

        foreach (Doctor::all() as $i => $doctor) {
            foreach ($times as $j => $time) {
                [$name, $phone, $reason] = $patients[($i + $j) % count($patients)];

                $booker = $j === 0 ? $user : $admin; // demo user owns some bookings
                $booker->appointments()->create([
                    'doctor_id' => $doctor->id,
                    'patient_name' => $name,
                    'patient_phone' => $phone,
                    'appointment_date' => now()->addDays($i + 1)->toDateString(),
                    'appointment_time' => $time,
                    'reason' => $reason,
                    'status' => 'scheduled',
                ]);
            }
        }
    }
}
