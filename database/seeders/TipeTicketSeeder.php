<?php

namespace Database\Seeders;

use App\Models\TipeTicket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipeTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TipeTicket::create([
            'nama' => 'Reguler',
            'deskripsi' => 'Tiket standar dengan akses normal ke acara',
            'status' => true,
        ]);

        TipeTicket::create([
            'nama' => 'Premium',
            'deskripsi' => 'Tiket premium dengan akses VIP dan fasilitas eksklusif',
            'status' => true,
        ]);

        TipeTicket::create([
            'nama' => 'VIP',
            'deskripsi' => 'Tiket VIP dengan akses full ke semua area acara',
            'status' => true,
        ]);

        TipeTicket::create([
            'nama' => 'Student',
            'deskripsi' => 'Tiket khusus pelajar dengan harga terjangkau',
            'status' => true,
        ]);
    }
}
