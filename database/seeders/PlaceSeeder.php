<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $places = [
            [
                'name'        => 'Kinokuniya Jakarta',
                'category'    => 'Anime',
                'description' => 'Toko buku Jepang terbesar di Jakarta, menjual manga, light novel, dan majalah anime.',
                'latitude'    => -6.2050,
                'longitude'   => 106.8230,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Akihabara Jakarta (Mangga Dua)',
                'category'    => 'Merchandise',
                'description' => 'Pusat perbelanjaan elektronik dan merchandise anime terbesar di Jakarta.',
                'latitude'    => -6.1462,
                'longitude'   => 106.8258,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Komunitas Cosplay Bandung',
                'category'    => 'Cosplay',
                'description' => 'Komunitas cosplay aktif di Bandung, rutin mengadakan gathering dan sesi foto.',
                'latitude'    => -6.9147,
                'longitude'   => 107.6098,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Anime Festival Asia Surabaya',
                'category'    => 'Event',
                'description' => 'Event anime terbesar di Jawa Timur, diadakan setiap tahun di Surabaya.',
                'latitude'    => -7.2575,
                'longitude'   => 112.7521,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Toko Anime Jogja',
                'category'    => 'Merchandise',
                'description' => 'Toko khusus merchandise anime dan manga di Yogyakarta.',
                'latitude'    => -7.7956,
                'longitude'   => 110.3695,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Studio Cosplay Bali',
                'category'    => 'Cosplay',
                'description' => 'Studio foto profesional untuk cosplay dengan berbagai latar belakang bertema Jepang.',
                'latitude'    => -8.6705,
                'longitude'   => 115.2126,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Komunitas Anime Medan',
                'category'    => 'Komunitas',
                'description' => 'Komunitas penggemar anime aktif di Medan, Sumatera Utara.',
                'latitude'    => 3.5952,
                'longitude'   => 98.6722,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Otaku Shop Semarang',
                'category'    => 'Merchandise',
                'description' => 'Toko merchandise anime dan figur koleksi di pusat kota Semarang.',
                'latitude'    => -7.0051,
                'longitude'   => 110.4381,
                'status'      => 'approved',
            ],
            [
                'name'        => 'Makassar Anime Community',
                'category'    => 'Komunitas',
                'description' => 'Komunitas anime terbesar di Sulawesi, rutin mengadakan screening dan cosplay meet.',
                'latitude'    => -5.1477,
                'longitude'   => 119.4327,
                'status'      => 'approved',
            ],
            [
                'name'        => 'J-Fest Malang',
                'category'    => 'Event',
                'description' => 'Festival Jepang tahunan di Malang yang menampilkan cosplay, J-music, dan budaya Jepang.',
                'latitude'    => -7.9666,
                'longitude'   => 112.6326,
                'status'      => 'approved',
            ],
        ];

        foreach ($places as $place) {
            Place::create(array_merge($place, ['user_id' => $user?->id ?? 1]));
        }
    }
}
