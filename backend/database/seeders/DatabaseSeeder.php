<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@funrun.test'],
            [
                'name' => 'Admin Fun Run',
                'password' => Hash::make('password'),
                'phone' => '081234567890',
                'role' => 'admin',
            ]
        );

        // 2. Demo Participant
        $runnerUser = User::firstOrCreate(
            ['email' => 'runner@funrun.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone' => '081987654321',
                'role' => 'participant',
            ]
        );

        // 3. Main Single Event
        $event = Event::firstOrCreate(
            ['slug' => 'smakzie-fun-run-2026'],
            [
                'title' => 'SMAKZIE FUN RUN 2026',
                'description' => 'Ajang lari festival tahunan terbesar yang memadukan olahraga, hiburan musik, dan kuliner sehat. Nikmati rute steril dengan pemandangan ikonik kota, water station setiap 2.5 km, medali finisher metalik eksklusif, jersey dry-fit premium, dan goodie bag menarik.',
                'event_date' => '2026-10-25',
                'start_time' => '05:30 WIB',
                'location' => 'Kampus 1 (Utama): Jl. Siliwangi No.41, Sawah Gede, Kec. Cianjur, Kabupaten Cianjur, Jawa Barat 43212',
                'location_map_url' => 'https://maps.google.com/?q=SMKN+1+Cianjur',
                'banner_image' => 'https://images.unsplash.com/photo-1452626038306-9aae5e071dd3?w=1200&auto=format&fit=crop&q=80',
                'route_image' => 'https://images.unsplash.com/photo-1530549387789-4c1017266635?w=1000&auto=format&fit=crop&q=80',
                'registration_start' => '2026-08-01',
                'registration_end' => '2026-10-20',
                'rpc_start_date' => '2026-10-23',
                'rpc_end_date' => '2026-10-24',
                'rpc_location' => 'Kampus 1 (Utama): Jl. Siliwangi No.41, Sawah Gede, Kec. Cianjur, Kabupaten Cianjur, Jawa Barat 43212',
                'rpc_rules' => '1. Tunjukkan E-Tiket ber-QR Code dari aplikasi Flutter / PDF. 2. Bawa KTP/Paspor asli yang sesuai data pendaftar. 3. Pengambilan dapat diwakilkan dengan surat kuasa bermaterai dan fotokopi KTP peserta.',
                'status' => 'active',
            ]
        );

        // 4. Categories
        $cat5k = Category::firstOrCreate(
            ['event_id' => $event->id, 'bib_prefix' => '5K'],
            [
                'name' => '5K Fun Run',
                'distance_km' => 5.00,
                'price' => 150000,
                'quota' => 1000,
                'description' => 'Kategori santai cocok untuk pemula, keluarga, dan komunitas. Water station tersedia di km 2.5.',
                'is_active' => true,
            ]
        );

        $cat10k = Category::firstOrCreate(
            ['event_id' => $event->id, 'bib_prefix' => '10K'],
            [
                'name' => '10K Challenge',
                'distance_km' => 10.00,
                'price' => 250000,
                'quota' => 750,
                'description' => 'Kategori kompetitif dengan timing chip resmi, refreshment isotonik di 3 titik, dan podium pemenang.',
                'is_active' => true,
            ]
        );

        $cat21k = Category::firstOrCreate(
            ['event_id' => $event->id, 'bib_prefix' => '21K'],
            [
                'name' => '21K Half Marathon',
                'distance_km' => 21.10,
                'price' => 400000,
                'quota' => 500,
                'description' => 'Tantangan endurance half marathon melewati jalan protokol Jakarta dengan batas waktu (COT) 3.5 jam.',
                'is_active' => true,
            ]
        );

        // 5. Sample Paid Order & Tickets
        $order = Order::firstOrCreate(
            ['order_number' => 'RUN-202610-0001'],
            [
                'user_id' => $runnerUser->id,
                'total_amount' => 400000, // 150k + 250k
                'payment_status' => 'paid',
                'payment_type' => 'qris',
                'paid_at' => now(),
                'notes' => 'Pembayaran lunas via QRIS Demo',
            ]
        );

        // Sample Ticket 1: 5K
        Ticket::firstOrCreate(
            ['ticket_code' => 'TKT-5K-0001'],
            [
                'order_id' => $order->id,
                'category_id' => $cat5k->id,
                'bib_number' => '5K-0001',
                'qr_code_hash' => 'NFR2026-5K-0001-' . Str::random(8),
                'runner_name' => 'Budi Santoso',
                'runner_id_card' => '3171012345670001',
                'runner_email' => 'budi.santoso@gmail.com',
                'runner_phone' => '081987654321',
                'emergency_contact_name' => 'Dewi Lestari (Istri)',
                'emergency_contact_phone' => '081234567800',
                'blood_type' => 'O',
                'jersey_size' => 'L',
                'is_race_pack_collected' => false,
                'is_checked_in' => false,
            ]
        );

        // Sample Ticket 2: 10K
        Ticket::firstOrCreate(
            ['ticket_code' => 'TKT-10K-0001'],
            [
                'order_id' => $order->id,
                'category_id' => $cat10k->id,
                'bib_number' => '10K-0001',
                'qr_code_hash' => 'NFR2026-10K-0001-' . Str::random(8),
                'runner_name' => 'Siti Rahmawati',
                'runner_id_card' => '3171012345670002',
                'runner_email' => 'siti.rahmawati@gmail.com',
                'runner_phone' => '081987654322',
                'emergency_contact_name' => 'Ahmad Fauzi (Kakak)',
                'emergency_contact_phone' => '081234567801',
                'blood_type' => 'A',
                'jersey_size' => 'M',
                'is_race_pack_collected' => true,
                'race_pack_collected_at' => now()->subDay(),
                'race_pack_admin_name' => 'Admin Fun Run',
                'is_checked_in' => false,
            ]
        );
    }
}
