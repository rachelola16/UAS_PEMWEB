<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SleepJournal;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@sleepypanda.com',
            'hashed_password' => Hash::make('password123'),
        ]);

        // Create sample users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'hashed_password' => Hash::make('password123'),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'hashed_password' => Hash::make('password123'),
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob@example.com',
                'hashed_password' => Hash::make('password123'),
            ],
            [
                'name' => 'Alice Brown',
                'email' => 'alice@example.com',
                'hashed_password' => Hash::make('password123'),
            ],
            [
                'name' => 'Charlie Davis',
                'email' => 'charlie@example.com',
                'hashed_password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);
            
            // Create sample sleep journals for each user
            for ($i = 0; $i < 30; $i++) {
                $date = now()->subDays($i);
                $sleepHour = rand(21, 23);
                $wakeHour = rand(5, 8);
                
                SleepJournal::create([
                    'user_id' => $user->id,
                    'date' => $date->toDateString(),
                    'sleep_time' => sprintf('%02d:00', $sleepHour),
                    'wake_time' => sprintf('%02d:00', $wakeHour),
                    'duration_hours' => rand(5, 9),
                    'duration_minutes' => rand(0, 59),
                    'quality' => ['poor', 'fair', 'good', 'excellent'][rand(0, 3)],
                    'notes' => 'Sample sleep record',
                ]);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@sleepypanda.com / password123');
    }
}
