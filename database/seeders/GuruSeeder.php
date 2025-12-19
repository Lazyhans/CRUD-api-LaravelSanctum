<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $gurus = [
            ['nama' => 'Lisa', 'nip' => 'G345', 'mata_pelajaran' => 'Matematika', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Burhan', 'nip' => 'G346', 'mata_pelajaran' => 'Bahasa Jawa', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Arya Pratama', 'nip' => 'G347', 'mata_pelajaran' => 'IPA', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Abdul Mughni', 'nip' => 'G348', 'mata_pelajaran' => 'Sejarah', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Dedi Pratama', 'nip' => 'G349', 'mata_pelajaran' => 'Pendidikan Jasmani', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('gurus')->insert($gurus);
    }
}
