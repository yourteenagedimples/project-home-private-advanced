<?php

namespace Database\Seeders;


use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        produk::create([
            'nama'=> 'Produk A',
            'harga'=> '10000'
        ]);
        produk::create([
            'nama'=> 'Produk B',
            'harga'=> '20000'
        ]);
        produk::create([
            'nama'=> 'Poduk C',
            'harga'=> '30000'
        ]);
        produk::create([
            'nama'=> 'Poduk D',
            'harga'=> '40000'
        ]);
        produk::create([
            'nama'=> 'Poduk E',
            'harga'=> '50000'
        ]);
    }
}
