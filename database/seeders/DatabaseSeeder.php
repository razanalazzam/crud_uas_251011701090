<?php

namespace Database\Seeders;

use App\Models\Dessert;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Razan Muhammad Al-azzam',
                'email' => 'admin@kelanacafe.id',
                'password' => Hash::make('admin123'),
            ]
        );

        $desserts = [
            [
                'gambar' => 'es-pisang-ijo.jpg',
                'nama_dessert' => 'Pisang Ijo Senja Makassar',
                'komposisi' => 'Pisang raja, tepung beras, daun pandan, santan, sirup cocopandan, es serut',
                'harga' => 28000,
                'kategori' => 'Es',
                'asal_daerah' => 'Makassar',
                'deskripsi' => 'Manis pisang raja kukus berbalut dadar pandan lembut, bertemu kuah santan dingin yang menenangkan sore.',
            ],
            [
                'gambar' => 'klappertaart.jpg',
                'nama_dessert' => 'Klappertaart Hangat Manado',
                'komposisi' => 'Kelapa muda, susu segar, mentega, kuning telur, kayu manis, kismis, kenari',
                'harga' => 34000,
                'kategori' => 'Kue',
                'asal_daerah' => 'Manado',
                'deskripsi' => 'Kelapa muda lembut yang dipanggang perlahan bersama kenari sangrai dan sejumput kayu manis yang akrab.',
            ],
            [
                'gambar' => 'serabi-solo.jpg',
                'nama_dessert' => 'Serabi Pandan Notosuman',
                'komposisi' => 'Tepung beras, santan kental, gula pasir, daun pandan, nangka, cokelat',
                'harga' => 24000,
                'kategori' => 'Kue',
                'asal_daerah' => 'Solo',
                'deskripsi' => 'Pinggiran renyah dan tengah yang lembut beraroma pandan, membawa pulang kehangatan pagi di Solo.',
            ],
            [
                'gambar' => 'bika-ambon.jpg',
                'nama_dessert' => 'Bika Ambon Harum Serai',
                'komposisi' => 'Tepung tapioka, santan, telur, serai, daun jeruk, gula pasir',
                'harga' => 32000,
                'kategori' => 'Kue',
                'asal_daerah' => 'Medan',
                'deskripsi' => 'Tekstur bersarang yang kenyal dengan wangi serai dan daun jeruk yang langsung menyapa sejak suapan pertama.',
            ],
            [
                'gambar' => 'es-teler.jpg',
                'nama_dessert' => 'Es Teler Kelana',
                'komposisi' => 'Alpukat mentega, nangka manis, kelapa muda, susu kental manis, santan, es serut',
                'harga' => 30000,
                'kategori' => 'Es',
                'asal_daerah' => 'Jawa Tengah',
                'deskripsi' => 'Racikan klasik alpukat mentega, nangka harum, dan kelapa muda dalam segelas es yang jujur dan menyegarkan.',
            ],
            [
                'gambar' => 'lapis-legit.jpg',
                'nama_dessert' => 'Lapis Legit Lima Rempah',
                'komposisi' => 'Kuning telur, mentega wijsman, gula halus, kayu manis, kapulaga, cengkih',
                'harga' => 42000,
                'kategori' => 'Kue',
                'asal_daerah' => 'Jakarta',
                'deskripsi' => 'Kesabaran di tiap lapis tipisnya—wangi mentega dan lima rempah hangat untuk menemani obrolan panjang.',
            ],
            [
                'gambar' => 'puding-gula-aren.jpg',
                'nama_dessert' => 'Puding Gula Aren Pelabuhan',
                'komposisi' => 'Agar-agar, gula aren asli, santan kelapa, daun pandan, garam laut',
                'harga' => 26000,
                'kategori' => 'Puding',
                'asal_daerah' => 'Banten',
                'deskripsi' => 'Manis karamel gula aren asli yang berpadu lembut dengan gurih santan dan sejumput garam laut.',
            ],
            [
                'gambar' => 'pisang-goreng-madu.jpg',
                'nama_dessert' => 'Pisang Goreng Madu Hutan',
                'komposisi' => 'Pisang raja matang, madu hutan, tepung beras, wijen sangrai, vanila',
                'harga' => 25000,
                'kategori' => 'Gorengan',
                'asal_daerah' => 'Jakarta',
                'deskripsi' => 'Renyah karamel di luar, lembut di dalam, disempurnakan madu hutan hangat dan taburan wijen sangrai.',
            ],
        ];

        foreach ($desserts as $item) {
            Dessert::updateOrCreate(
                ['nama_dessert' => $item['nama_dessert']],
                $item
            );
        }
    }
}