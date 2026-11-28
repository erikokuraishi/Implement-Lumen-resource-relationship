<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Membuat 3 user dengan role berbeda. Password semuanya: password123
     */
    public function run()
    {
        $users = [
            ['name' => 'Admin',  'email' => 'admin@example.com',  'role' => 'admin'],
            ['name' => 'Editor', 'email' => 'editor@example.com', 'role' => 'editor'],
            ['name' => 'Reader', 'email' => 'reader@example.com', 'role' => 'reader'],
        ];

        foreach ($users as $data) {
            if (User::where('email', $data['email'])->exists()) {
                continue;
            }

            $user = new User;
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = app('hash')->make('password123');
            $user->role = $data['role'];
            $user->save();
        }
    }
}
