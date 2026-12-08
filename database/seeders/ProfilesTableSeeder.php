<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfilesTableSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'admin@example.com'  => ['first_name' => 'Admin',  'last_name' => 'Satu', 'summary' => 'Ini adalah profile admin'],
            'editor@example.com' => ['first_name' => 'Editor', 'last_name' => 'Satu', 'summary' => 'Ini adalah profile editor'],
            'reader@example.com' => ['first_name' => 'Reader', 'last_name' => 'Satu', 'summary' => 'Ini adalah profile reader'],
        ];

        foreach ($data as $email => $profile) {
            $user = User::where('email', $email)->first();
            if ($user) {
                Profile::updateOrCreate(['user_id' => $user->id], $profile);
            }
        }
    }
}
