<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat folder jika belum ada
        $imagePath = public_path('images/events');
        if (!File::exists($imagePath)) {
            File::makeDirectory($imagePath, 0755, true);
        }

        $events = [
            [
                'user_id' => 1,
                'judul' => 'Konser Musik Rock',
                'deskripsi' => 'Nikmati malam penuh energi dengan band rock terkenal.',
                'tanggal_waktu' => '2024-08-15 19:00:00',
                'lokasi' => 'Stadion Utama',
                'kategori_id' => 1,
                'gambar' => 'konser_rock.jpg',
                'image_url' => 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=500&q=80',
            ],
            [
                'user_id' => 1,
                'judul' => 'Pameran Seni Kontemporer',
                'deskripsi' => 'Jelajahi karya seni modern dari seniman lokal dan internasional.',
                'tanggal_waktu' => '2024-09-10 10:00:00',
                'lokasi' => 'Galeri Seni Kota',
                'kategori_id' => 2,
                'gambar' => 'pameran_seni.jpg',
                'image_url' => 'https://images.unsplash.com/photo-1561214115-6d2f1b0609fa?w=500&q=80',
            ],
            [
                'user_id' => 1,
                'judul' => 'Festival Makanan Internasional',
                'deskripsi' => 'Cicipi berbagai hidangan lezat dari seluruh dunia.',
                'tanggal_waktu' => '2024-10-05 12:00:00',
                'lokasi' => 'Taman Kota',
                'kategori_id' => 3,
                'gambar' => 'festival_makanan.jpg',
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561af1?w=500&q=80',
            ],
        ];

        foreach ($events as $event) {
            // Download dan simpan gambar
            try {
                $imageUrl = $event['image_url'];
                $fileName = $event['gambar'];
                $filePath = $imagePath . '/' . $fileName;

                // Download gambar dari URL
                $imageContent = file_get_contents($imageUrl);
                if ($imageContent !== false) {
                    File::put($filePath, $imageContent);
                }
            } catch (\Exception $e) {
                // Jika gagal download, skip gambar
                \Log::warning("Failed to download image: " . $e->getMessage());
            }

            // Hapus image_url sebelum create
            unset($event['image_url']);
            Event::create($event);
        }
    }
}
