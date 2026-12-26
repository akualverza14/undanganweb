<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Setting;
use App\Models\Template;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'admin_whatsapp'],
            ['value' => '6281234567890']
        );

        $data = [
            [
                'nama' => 'Arka & Naya',
                'slug' => 'arka-naya',
                'kategori' => 'Klasik Editorial',
                'harga' => 149000,
                'gambar' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Tipografi editorial berkelas dengan nuansa hangat.',
                'warna_font' => ['primary' => '#1c1917', 'bg' => '#faf8f5', 'font' => 'Playfair Display'],
            ],
            [
                'nama' => 'Sora Monochrome',
                'slug' => 'sora-monochrome',
                'kategori' => 'Minimalis & Modern',
                'harga' => 129000,
                'gambar' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Tampilan bersih hitam putih modern fokus pada galeri.',
                'warna_font' => ['primary' => '#000000', 'bg' => '#ffffff', 'font' => 'Inter'],
            ],
            [
                'nama' => 'Kirana Keraton',
                'slug' => 'kirana-keraton',
                'kategori' => 'Adat & Nusantara',
                'harga' => 179000,
                'gambar' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Ornamen klasik Jawa bernuansa emas dan coklat sakral.',
                'warna_font' => ['primary' => '#78350f', 'bg' => '#fef3c7', 'font' => 'Cormorant Garamond'],
            ],
            [
                'nama' => 'Senja Botanical',
                'slug' => 'senja-botanical',
                'kategori' => 'Klasik Editorial',
                'harga' => 149000,
                'gambar' => 'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Sentuhan ilustrasi daun lembut bergaya majalah modern.',
                'warna_font' => ['primary' => '#3f6212', 'bg' => '#f7fee7', 'font' => 'Lora'],
            ],
            [
                'nama' => 'Minang Songket',
                'slug' => 'minang-songket',
                'kategori' => 'Adat & Nusantara',
                'harga' => 179000,
                'gambar' => 'https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Perpaduan motif songket tradisional dengan navigasi modern.',
                'warna_font' => ['primary' => '#991b1b', 'bg' => '#fff1f2', 'font' => 'Cinzel'],
            ],
        ];

        foreach ($data as $i => $item) {
            $tpl = Template::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'nama' => $item['nama'],
                    'kategori' => $item['kategori'],
                    'thumbnail' => $item['gambar'],
                    'deskripsi' => $item['deskripsi'],
                    'link_demo' => '/demo/' . $item['slug'],
                    'pengaturan_warna_font' => $item['warna_font'],
                    'is_active' => true,
                ]
            );

            Catalog::updateOrCreate(
                ['template_id' => $tpl->id],
                [
                    'judul' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'harga' => $item['harga'],
                    'gambar' => $item['gambar'],
                    'urutan' => $i + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}