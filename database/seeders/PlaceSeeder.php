<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@jelajahaceh.test'],
            ['name' => 'Demo JelajahAceh', 'password' => 'password123']
        );
        $samples = [
            ['nama'=>'Pantai Lampuuk','kategori'=>'wisata','kota'=>'Aceh Besar','alamat'=>'Kecamatan Lhoknga, Aceh Besar','harga'=>5000,'rating'=>5,'deskripsi'=>'Pantai dengan pasir putih dan panorama laut yang indah.','foto_url'=>'https://images.unsplash.com/photo-1500375592092-40eb2168fd21'],
            ['nama'=>'Masjid Raya Baiturrahman','kategori'=>'wisata','kota'=>'Banda Aceh','alamat'=>'Jalan Moh. Jam, Banda Aceh','harga'=>0,'rating'=>5,'deskripsi'=>'Landmark bersejarah dan ikon kebanggaan masyarakat Aceh.','foto_url'=>'https://images.unsplash.com/photo-1564769625905-50e93615e769'],
            ['nama'=>'Mie Aceh','kategori'=>'kuliner','kota'=>'Banda Aceh','alamat'=>'Banda Aceh','harga'=>20000,'rating'=>5,'deskripsi'=>'Kuliner khas Aceh dengan pilihan mie goreng atau kuah.','foto_url'=>'https://images.unsplash.com/photo-1569718212165-3a8278d5f624'],
            ['nama'=>'Pantai Iboih','kategori'=>'wisata','kota'=>'Sabang','alamat'=>'Iboih, Sukakarya, Kota Sabang','harga'=>10000,'rating'=>5,'deskripsi'=>'Destinasi bahari dengan air jernih dan keindahan bawah laut.','foto_url'=>'https://images.unsplash.com/photo-1507525428034-b723cf961d3e'],
            ['nama'=>'Kopi Aceh','kategori'=>'kuliner','kota'=>'Banda Aceh','alamat'=>'Banda Aceh','harga'=>12000,'rating'=>4,'deskripsi'=>'Nikmati cita rasa kopi khas Aceh.','foto_url'=>'https://images.unsplash.com/photo-1442512595331-e89e73853f31'],
        ];
        foreach ($samples as $sample) $user->places()->firstOrCreate(['nama'=>$sample['nama'], 'kota'=>$sample['kota']], $sample);
    }
}
