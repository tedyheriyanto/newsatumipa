<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {

        LazyCollection::make(function () {
            $handle = fopen(base_path("database/data_source/Kapasitas Ruang Kuliah - Edited.csv"), 'r');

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
                        "nama_ruangan" => $row['0'],
                        "kode_ruangan" => $row['1'],
                        "jenis_gedung" => $row['2'],
                        "kapasitas" => $row['3'],
                        "created_at" => now(),
                        "updated_at" => now(),
                    ];
                })->toArray();

                DB::table('ruangan')->insert($records);
            });
    }
}
