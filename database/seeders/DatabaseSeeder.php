<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'admin', 'student1' => 'student', 'student2' => 'student'] as $name => $role) {
            $password = 'Aa1!' . bin2hex(random_bytes(6));

            User::firstOrNew(['email' => "$name@portal.test"])
                ->forceFill(['name' => ucfirst($name), 'password' => $password, 'role' => $role])
                ->save();

            $this->command->info("$name@portal.test  $password");
        }
    }
}