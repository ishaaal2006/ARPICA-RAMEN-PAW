<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\TicketType;
use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create(['name' => 'Owner Arpica', 'email' => 'owner@arpicaramen.id', 'password' => Hash::make('password123'), 'role' => 'owner', 'phone' => '08120000001']);
        User::create(['name' => 'Staf Loket', 'email' => 'staf@arpicaramen.id', 'password' => Hash::make('password123'), 'role' => 'staff', 'phone' => '08120000002']);
        User::create(['name' => 'Pelanggan Demo', 'email' => 'pelanggan@arpicaramen.id', 'password' => Hash::make('password123'), 'role' => 'customer', 'phone' => '08120000003']);

        TicketType::create(['name' => 'Tiket Masuk Weekday', 'day_category' => 'weekday', 'price' => 10000, 'daily_quota' => 300, 'description' => 'Berlaku Senin–Kamis (Jumat Tutup). Akses masuk area wisata & Caffee.']);
        TicketType::create(['name' => 'Tiket Masuk Weekend', 'day_category' => 'weekend', 'price' => 15000, 'daily_quota' => 500, 'description' => 'Berlaku Sabtu–Minggu & Libur. Akses penuh wahana & hiburan.']);

        $facilities = [
            ['name' => 'Waterboom', 'category' => 'Wahana Air', 'badge_text' => 'Populer', 'description' => 'Kolam renang keluarga & seluncuran air seru.'],
            ['name' => 'Caffee & Ramen', 'category' => 'Kuliner', 'badge_text' => 'Signature', 'description' => 'Ramen autentik hangat & kopi santai.'],
            ['name' => 'Villa', 'category' => 'Penginapan', 'badge_text' => 'Keluarga', 'description' => 'Penginapan privat nyaman untuk rombongan.'],
            ['name' => 'Glamping', 'category' => 'Penginapan', 'badge_text' => 'Estetik', 'description' => 'Kemah mewah alam terbuka dengan kasur empuk.'],
            ['name' => 'Wedding Venue', 'category' => 'Event', 'badge_text' => 'Outdoor', 'description' => 'Area pernikahan romantis berkapasitas besar.'],
            ['name' => 'Meeting Room', 'category' => 'Bisnis', 'badge_text' => 'Full AC', 'description' => 'Ruang rapat privat lengkap dengan proyektor.'],
            ['name' => 'Karaoke Room', 'category' => 'Hiburan', 'badge_text' => 'Privat', 'description' => 'Ruang karaoke kedap suara dengan audio premium.'],
        ];
        foreach ($facilities as $f) { Facility::create($f); }
    }
}