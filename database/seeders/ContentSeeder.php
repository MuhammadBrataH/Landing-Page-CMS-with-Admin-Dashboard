<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hero;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\Cta;
use App\Models\Setting;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hero Section
        Hero::create([
            'title' => 'Selamat Datang di Platform Kami',
            'subtitle' => 'Solusi terbaik untuk kebutuhan digital Anda dengan teknologi terkini dan inovasi yang terus berkembang'
        ]);

        // Features
        Feature::create([
            'title' => 'Cepat & Efisien',
            'description' => 'Platform kami dioptimalkan untuk performa maksimal dan kecepatan tinggi',
            'icon' => 'fas fa-rocket',
            'order' => 1,
        ]);

        Feature::create([
            'title' => 'Aman & Terpercaya',
            'description' => 'Keamanan data Anda adalah prioritas utama kami dengan enkripsi tingkat tinggi',
            'icon' => 'fas fa-shield-alt',
            'order' => 2,
        ]);

        Feature::create([
            'title' => 'Mudah Digunakan',
            'description' => 'Interface yang intuitif dan user-friendly untuk semua kalangan',
            'icon' => 'fas fa-users',
            'order' => 3,
        ]);

        // Gallery (placeholder URLs - nanti bisa diganti)
        Gallery::create([
            'title' => 'Teknologi Modern',
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800',
        ]);

        Gallery::create([
            'title' => 'Tim Profesional',
            'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800',
        ]);

        Gallery::create([
            'title' => 'Lingkungan Kerja',
            'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800',
        ]);

        // CTA Section
        Cta::create([
            'title' => 'Siap Memulai?',
            'subtitle' => 'Bergabunglah dengan ribuan pengguna yang sudah mempercayai platform kami'
        ]);

        // Settings
        Setting::create([
            'site_name' => 'Laravel',
            'site_title' => 'Practice Laravel',
            'email' => 'info@example.com',
            'phone' => '+62 123 4567 890',
            'address' => 'Jakarta, Indonesia',
            'footer_about' => 'Platform terbaik untuk solusi digital Anda dengan teknologi terkini dan layanan profesional.'
        ]);
    }
}
