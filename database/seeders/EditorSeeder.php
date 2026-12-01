<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EditorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $editors = [
            [
                'name' => 'Editor SMAN 1 Pare',
                'email' => 'Editor@gmail.com',
                'password' => Hash::make('editor123'),
                'role' => 'editor',
            ],
            [
                'name' => 'Humas SMAN 1 Pare',
                'email' => 'humas.editor@sman1pare.sch.id',
                'password' => Hash::make('editor123'),
                'role' => 'editor',
            ],
        ];

        foreach ($editors as $editor) {
            User::updateOrCreate(
                ['email' => $editor['email']],
                $editor
            );
        }
    }
}
