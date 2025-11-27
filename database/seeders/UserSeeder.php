<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::updateOrCreate(["email" => "husseinarfat49@gmail.com"], [
            "name"     => "hussein",
            "password" => bcrypt("12345678"),
        ]);
    }
}
