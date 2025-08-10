@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <a href="{{ route('products') }}" class="text-yellow-500 hover:text-yellow-400">Produk</a>
        <span class="text-gray-500"> / </span>
        <span class="text-gray-300">Briket Kelapa Premium</span>
    </nav>
    
    <div class="flex flex-col md:flex-row gap-8">
        <!-- Product Image -->
        <div class="md:w-1/2">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="bg-gray-700 h-96 flex items-center justify-center">
                    <span class="text-white text-2xl">[Product Image]</span>
                </div>
            </div>
        </div>
        
        <!-- Product Details -->
        <div class="md:w-1/2">
            <h1 class="text-3xl font-bold mb-4">Briket Kelapa Premium</h1>
            <p class="text-gray-300 mb-6">Briket berkualitas tinggi dari tempurung kelapa pilihan dengan proses produksi yang ramah lingkungan.</p>
            
            <!-- Technical Specifications -->
            <div class="bg-gray-800 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Spesifikasi Teknis</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <h3 class="font-semibold text-yellow-500">Nilai Kalor</h3>
                        <p>6500 kcal/kg</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-yellow-500">Kadar Abu</h3>
                        <p>3.5%</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-yellow-500">Kelembapan</h3>
                        <p>8.2%</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-yellow-500">Karbon Tetap</h3>
                        <p>85.3%</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-yellow-500">Waktu Pembakaran</h3>
                        <p>90 menit</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-yellow-500">Dimensi</h3>
                        <p>5cm x 5cm x 5cm</p>
                    </div>
                </div>
            </div>
            
            <!-- CTA Button -->
            <button class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-6 rounded-lg focus:outline-none focus:shadow-outline transition duration-300">
                Hubungi Kami untuk Penawaran
            </button>
        </div>
    </div>
</div>
@endsection