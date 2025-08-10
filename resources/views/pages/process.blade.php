@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Proses Produksi</h1>
    
    <!-- Dynamic Content -->
    @if($content)
        <div class="prose prose-invert max-w-none mb-12">
            {!! $content !!}
        </div>
    @endif
    
    <!-- Process Steps -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Step 1 -->
        <div class="bg-gray-800 p-6 rounded-lg text-center process-step">
            <div class="text-4xl font-bold text-yellow-500 mb-4">1</div>
            <h3 class="text-xl font-bold mb-2">Pengumpulan Bahan Baku</h3>
            <p>Tempurung kelapa dikumpulkan dari petani lokal.</p>
        </div>
        
        <!-- Step 2 -->
        <div class="bg-gray-800 p-6 rounded-lg text-center process-step">
            <div class="text-4xl font-bold text-yellow-500 mb-4">2</div>
            <h3 class="text-xl font-bold mb-2">Pengeringan</h3>
            <p>Bahan baku dikeringkan untuk mengurangi kadar air.</p>
        </div>
        
        <!-- Step 3 -->
        <div class="bg-gray-800 p-6 rounded-lg text-center process-step">
            <div class="text-4xl font-bold text-yellow-500 mb-4">3</div>
            <h3 class="text-xl font-bold mb-2">Penghancuran</h3>
            <p>Tempurung dihancurkan menjadi serbuk halus.</p>
        </div>
        
        <!-- Step 4 -->
        <div class="bg-gray-800 p-6 rounded-lg text-center process-step">
            <div class="text-4xl font-bold text-yellow-500 mb-4">4</div>
            <h3 class="text-xl font-bold mb-2">Pembentukan</h3>
            <p>Serbuk dipress menjadi bentuk briket.</p>
        </div>
        
        <!-- Step 5 -->
        <div class="bg-gray-800 p-6 rounded-lg text-center process-step">
            <div class="text-4xl font-bold text-yellow-500 mb-4">5</div>
            <h3 class="text-xl font-bold mb-2">Pengemasan</h3>
            <p>Briket dikemas dan siap untuk didistribusikan.</p>
        </div>
    </div>
    
    <!-- Process Visualization -->
    <div class="mt-12 bg-gray-800 rounded-lg p-8">
        <h2 class="text-2xl font-bold mb-4 text-center">Visualisasi Proses</h2>
        <div class="flex flex-col md:flex-row items-center justify-between">
            <div class="mb-6 md:mb-0 md:w-1/3">
                <div class="bg-gray-700 h-48 flex items-center justify-center rounded">
                    <span class="text-white">[Bahan Baku]</span>
                </div>
            </div>
            <div class="mb-6 md:mb-0 md:w-1/3">
                <div class="bg-gray-700 h-48 flex items-center justify-center rounded">
                    <span class="text-white">[Proses Produksi]</span>
                </div>
            </div>
            <div class="md:w-1/3">
                <div class="bg-gray-700 h-48 flex items-center justify-center rounded">
                    <span class="text-white">[Produk Jadi]</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection