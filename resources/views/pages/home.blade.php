@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Selamat Datang di Briket B2B</h1>
    <p class="text-lg text-center mb-8">Produsen briket arang berkualitas tinggi untuk kebutuhan industri Anda.</p>
    
    <!-- Placeholder for hero section with video background -->
    <div class="relative h-96 mb-8 rounded-lg overflow-hidden">
        <div class="absolute inset-0 bg-gray-800 flex items-center justify-center">
            <span class="text-white">[Hero Video Background]</span>
        </div>
    </div>
    
    <!-- Placeholder for key features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gray-800 p-6 rounded-lg product-card">
            <h2 class="text-xl font-semibold mb-2">Kualitas Premium</h2>
            <p>Briket kami diproduksi dengan standar kualitas tertinggi untuk memastikan efisiensi dan keandalan.</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg product-card">
            <h2 class="text-xl font-semibold mb-2">Ramah Lingkungan</h2>
            <p>Produk kami dibuat dari bahan baku yang berkelanjutan dan proses produksi yang ramah lingkungan.</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg product-card">
            <h2 class="text-xl font-semibold mb-2">Pengiriman Global</h2>
            <p>Kami melayani pengiriman ke seluruh dunia dengan sistem logistik yang andal dan efisien.</p>
        </div>
    </div>
    
    <!-- Placeholder for statistics -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold mb-4">Statistik Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-800 p-4 rounded-lg stat-item">
                <span class="text-3xl font-bold text-yellow-500">1000+</span>
                <p>Ton Diekspor</p>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg stat-item">
                <span class="text-3xl font-bold text-yellow-500">50+</span>
                <p>Klien Puas</p>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg stat-item">
                <span class="text-3xl font-bold text-yellow-500">10+</span>
                <p>Tahun Pengalaman</p>
            </div>
        </div>
    </div>
</div>
@endsection