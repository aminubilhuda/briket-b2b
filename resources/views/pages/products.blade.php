@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Produk Kami</h1>
    
    <!-- Product Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Product Card 1 -->
        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg product-card">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Product Image]</span>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Briket Kelapa Premium</h3>
                <p class="text-gray-300 mb-4">Briket berkualitas tinggi dari tempurung kelapa pilihan.</p>
                <a href="{{ route('product.detail') }}" class="text-yellow-500 hover:text-yellow-400 font-semibold">Lihat Detail →</a>
            </div>
        </div>
        
        <!-- Product Card 2 -->
        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg product-card">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Product Image]</span>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Briket Kayu Hardwood</h3>
                <p class="text-gray-300 mb-4">Briket dari kayu hardwood dengan daya bakar tinggi.</p>
                <a href="#" class="text-yellow-500 hover:text-yellow-400 font-semibold">Lihat Detail →</a>
            </div>
        </div>
        
        <!-- Product Card 3 -->
        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg product-card">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Product Image]</span>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Briket Serbuk Kayu</h3>
                <p class="text-gray-300 mb-4">Solusi ramah lingkungan dari limbah serbuk kayu.</p>
                <a href="#" class="text-yellow-500 hover:text-yellow-400 font-semibold">Lihat Detail →</a>
            </div>
        </div>
    </div>
</div>
@endsection