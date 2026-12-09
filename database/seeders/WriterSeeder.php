<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $writers = [
            [
                'name' => 'Jurnalis SMAN 1 Pare',
                'email' => 'writer@gmail.com',
                'password' => Hash::make('writer123'),
                'role' => 'writer',
            ]
        ];

        foreach ($writers as $writer) {
            User::updateOrCreate(
                ['email' => $writer['email']],
                $writer
            );
        }
    }
}
