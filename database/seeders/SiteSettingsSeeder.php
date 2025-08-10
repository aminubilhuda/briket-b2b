<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General site settings
        SiteSetting::updateOrCreate(
            ['key' => 'site_name'],
            ['value' => 'Briket B2B']
        );

        SiteSetting::updateOrCreate(
            ['key' => 'company_address'],
            ['value' => 'Jl. Industri No. 123, Jakarta, Indonesia']
        );

        SiteSetting::updateOrCreate(
            ['key' => 'company_phone'],
            ['value' => '+62 21 1234 5678']
        );

        SiteSetting::updateOrCreate(
            ['key' => 'company_email'],
            ['value' => 'info@briketb2b.com']
        );

        // Social media links
        SiteSetting::updateOrCreate(
            ['key' => 'facebook_url'],
            ['value' => 'https://facebook.com/briketb2b']
        );

        SiteSetting::updateOrCreate(
            ['key' => 'instagram_url'],
            ['value' => 'https://instagram.com/briketb2b']
        );

        SiteSetting::updateOrCreate(
            ['key' => 'youtube_url'],
            ['value' => 'https://youtube.com/briketb2b']
        );

        // About page content
        SiteSetting::updateOrCreate(
            ['key' => 'about_content'],
            ['value' => '<p>Perusahaan kami didirikan pada tahun 2010 dengan visi untuk menjadi produsen briket arang terkemuka di Indonesia. Dengan komitmen terhadap kualitas dan keberlanjutan, kami telah berkembang menjadi penyuplai briket yang dipercaya oleh industri di seluruh negeri.</p><p>Kami menggunakan bahan baku dari sumber yang berkelanjutan dan menerapkan proses produksi yang ramah lingkungan. Setiap produk kami melalui kontrol kualitas yang ketat untuk memastikan standar tertinggi.</p>']
        );

        // Process page content
        SiteSetting::updateOrCreate(
            ['key' => 'process_content'],
            ['value' => '<p>Proses produksi briket kami dirancang untuk memastikan kualitas dan efisiensi yang optimal. Kami menggunakan teknologi terkini dan prosedur yang ketat untuk menghasilkan produk terbaik.</p><p>Dari pengumpulan bahan baku hingga pengemasan akhir, setiap langkah dipantau dengan cermat oleh tim ahli kami.</p>']
        );
    }
}