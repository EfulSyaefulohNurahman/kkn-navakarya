<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\WasteRecord;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class WasteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $residentsData = [
            [
                'no_kk' => '3201010101010001',
                'kepala_keluarga' => 'Budi Santoso',
                'alamat' => 'RT 01 RW 02 Dusun Krajan',
                'jumlah_anggota' => 4,
                'records' => [
                    ['organic' => 4.50, 'inorganic' => 1.80, 'residue' => 0.60, 'days_ago' => 6],
                    ['organic' => 3.80, 'inorganic' => 2.10, 'residue' => 0.50, 'days_ago' => 3],
                    ['organic' => 5.20, 'inorganic' => 1.50, 'residue' => 0.70, 'days_ago' => 0],
                ]
            ],
            [
                'no_kk' => '3201010101010002',
                'kepala_keluarga' => 'Siti Aminah',
                'alamat' => 'RT 02 RW 02 Dusun Krajan',
                'jumlah_anggota' => 3,
                'records' => [
                    ['organic' => 3.20, 'inorganic' => 1.20, 'residue' => 0.40, 'days_ago' => 5],
                    ['organic' => 4.00, 'inorganic' => 1.60, 'residue' => 0.50, 'days_ago' => 1],
                ]
            ],
            [
                'no_kk' => '3201010101010003',
                'kepala_keluarga' => 'Ahmad Fauzi',
                'alamat' => 'RT 01 RW 03 Dusun Waringin',
                'jumlah_anggota' => 5,
                'records' => [
                    ['organic' => 6.10, 'inorganic' => 2.50, 'residue' => 1.10, 'days_ago' => 4],
                    ['organic' => 5.80, 'inorganic' => 2.80, 'residue' => 0.90, 'days_ago' => 1],
                ]
            ],
            [
                'no_kk' => '3201010101010004',
                'kepala_keluarga' => 'Hendra Kusuma',
                'alamat' => 'RT 03 RW 01 Dusun Mekar',
                'jumlah_anggota' => 2,
                'records' => [
                    ['organic' => 2.50, 'inorganic' => 0.90, 'residue' => 0.30, 'days_ago' => 3],
                    ['organic' => 2.80, 'inorganic' => 1.10, 'residue' => 0.40, 'days_ago' => 0],
                ]
            ],
            [
                'no_kk' => '3201010101010005',
                'kepala_keluarga' => 'Dewi Lestari',
                'alamat' => 'RT 02 RW 01 Dusun Mekar',
                'jumlah_anggota' => 4,
                'records' => [
                    ['organic' => 4.90, 'inorganic' => 2.00, 'residue' => 0.80, 'days_ago' => 2],
                ]
            ],
        ];

        foreach ($residentsData as $r) {
            $resident = Resident::updateOrCreate(
                ['no_kk' => $r['no_kk']],
                [
                    'kepala_keluarga' => $r['kepala_keluarga'],
                    'alamat' => $r['alamat'],
                    'jumlah_anggota' => $r['jumlah_anggota'],
                ]
            );

            foreach ($r['records'] as $rec) {
                WasteRecord::create([
                    'resident_id' => $resident->id,
                    'organic_kg' => $rec['organic'],
                    'inorganic_kg' => $rec['inorganic'],
                    'residue_kg' => $rec['residue'],
                    'photo_url' => null,
                    'tanggal_timbang' => Carbon::now()->subDays($rec['days_ago'])->toDateString(),
                ]);
            }
        }
    }
}

