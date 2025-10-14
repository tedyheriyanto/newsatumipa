<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LazyCollection::make(function () {
            $handle = fopen(base_path("database/data_source/Data Dosen.csv"), 'r');

            while (($line = fgetcsv($handle, 4096)) !== false) {
                $dataString = implode(", ", $line);
                $row = explode(';', $dataString);
                yield $row;
            }

            fclose($handle);
        })
            ->skip(1)
            ->chunk(500)
            ->each(function (LazyCollection $chunk) {
                $records = $chunk->map(function ($row) {
                    return [
                        "nip_nidk" => $row['0'],
                        "jabatan_fungsional" => $row['1'],
                        "nama_dosen" => $row['2'],
                        "prodi_id" => $row['3'],
                        "created_at" => now(),
                        "updated_at" => now(),
                    ];
                })->toArray();

                DB::table('dosen')->insert($records);
            });
    }
}
