<?php

namespace Database\Seeders;

use App\Models\Kontak;
use Illuminate\Database\Seeder;

class KontakSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'no_hp' => '081234567801',
                'subjek' => 'Permintaan Penawaran Beras Premium',
                'pesan' => 'Halo tim PT Cibedug 3 Sejahtera, kami ingin menanyakan ketersediaan dan harga grosir Beras Premium untuk pengiriman rutin bulanan.',
                'status' => 'baru',
            ],
            [
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahma@example.com',
                'no_hp' => '082198765432',
                'subjek' => 'Konsultasi Pembuatan Website Perusahaan',
                'pesan' => 'Kami membutuhkan jasa pembuatan website company profile dan katalog produk untuk usaha agribisnis kami. Mohon jadwal diskusi.',
                'status' => 'dibaca',
            ],
        ];

        foreach ($messages as $message) {
            Kontak::updateOrCreate(
                ['email' => $message['email'], 'subjek' => $message['subjek']],
                $message
            );
        }
    }
}
