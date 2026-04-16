<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Mahasiswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun dosen
        User::create([
            'name'     => 'Fitria Claudya Lahinta',
            'email'    => 'fitriaclaudya@polimdo.ac.id',
            'password' => Hash::make('password123'),
            'role'     => 'dosen',
        ]);

        // Data mahasiswa contoh
       $dataMahasiswa = [
    ['name' => 'Putri Angellita',                'email' => 'putriangellita89@gmail.com',                         'nim' => '23024010'],
    ['name' => 'Muhammad Fajrianto Sallangan',   'email' => 'fajrianto@student.polimdo.ac.id',                    'nim' => '23024009'],
    ['name' => 'Anatasya Lumeta',                'email' => 'anatasya.lumeta@student.polimdo.ac.id',              'nim' => '22101021'],
        ];

        foreach ($dataMahasiswa as $data) {
            $email = $data['email'];

            $user = User::create([
                'name'     => $data['name'],
                'email'    => $email,
                'password' => Hash::make('password123'),
                'role'     => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id'  => $user->id,
                'nim'      => $data['nim'],
                'nama'     => $data['name'],
                'kelas'    => 'TI-3A',
                'angkatan' => '2022',
            ]);
        }
    }
}
