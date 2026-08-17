<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Setting;
use App\Models\Ticket;
use Illuminate\Support\Facades\Hash;

class DefaultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat User Admin default
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator Wisata',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Buat Settings Informasi Wisata
        $settings = [
            'tourist_spot_name' => 'Taman Rekreasi Biru Laut',
            'tourist_spot_description' => 'Destinasi wisata keluarga terbaik dengan keindahan pemandangan alam, kolam renang modern, area santai yang asri, serta berbagai wahana edukatif yang ramah anak.',
            'tourist_spot_address' => 'Jl. Pantai Indah No. 45, Bali, Indonesia',
            'tourist_spot_phone' => '081234567890',
            'tourist_spot_whatsapp' => '6281234567890',
            'tourist_spot_email' => 'info@birulaut.com',
            'tourist_spot_hours' => 'Setiap Hari, 08:00 - 17:00 WITA',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Buat Contoh Tiket
        $tickets = [
            [
                'name' => 'Tiket Masuk Reguler (Weekday)',
                'description' => 'Tiket masuk area wisata Taman Rekreasi Biru Laut untuk hari Senin s/d Jumat. Sudah termasuk akses ke kolam utama.',
                'price' => 25000,
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Masuk Reguler (Weekend & Libur)',
                'description' => 'Tiket masuk area wisata Taman Rekreasi Biru Laut untuk hari Sabtu, Minggu, dan Libur Nasional. Sudah termasuk akses ke kolam utama.',
                'price' => 35000,
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Paket Terusan (Semua Wahana)',
                'description' => 'Tiket masuk terusan yang memberikan akses ke seluruh wahana termasuk wahana air VIP, flying fox, dan bioskop 3D.',
                'price' => 60000,
                'is_active' => true,
            ]
        ];

        foreach ($tickets as $ticket) {
            Ticket::updateOrCreate(['name' => $ticket['name']], $ticket);
        }
    }
}
