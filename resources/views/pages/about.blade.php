@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Tentang Kami</h1>
    
    <!-- Dynamic Content -->
    @if($content)
        <div class="prose prose-invert max-w-none mb-12">
            {!! $content !!}
        </div>
    @endif
    
    <!-- Company History Timeline -->
    <div class="relative">
        <!-- Vertical line -->
        <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-yellow-500"></div>
        
        <!-- Timeline items -->
        <div class="mb-12 flex flex-col items-center timeline-item">
            <div class="flex flex-col md:flex-row-reverse items-center w-full mx-auto">
                <div class="md:w-1/2 px-8 py-4 bg-gray-800 rounded-lg shadow-lg">
                    <h3 class="text-2xl font-bold mb-2">2025</h3>
                    <p>Ekspansi pasar internasional dengan ekspor ke 10 negara baru.</p>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="rounded-full bg-yellow-500 border-4 border-gray-900 h-8 w-8 z-10"></div>
                </div>
            </div>
        </div>
        
        <div class="mb-12 flex flex-col items-center timeline-item">
            <div class="flex flex-col md:flex-row items-center w-full mx-auto">
                <div class="md:w-1/2 px-8 py-4 bg-gray-800 rounded-lg shadow-lg">
                    <h3 class="text-2xl font-bold mb-2">2020</h3>
                    <p>Pabrik baru dibangun dengan kapasitas produksi 5x lipat.</p>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="rounded-full bg-yellow-500 border-4 border-gray-900 h-8 w-8 z-10"></div>
                </div>
            </div>
        </div>
        
        <div class="mb-12 flex flex-col items-center timeline-item">
            <div class="flex flex-col md:flex-row-reverse items-center w-full mx-auto">
                <div class="md:w-1/2 px-8 py-4 bg-gray-800 rounded-lg shadow-lg">
                    <h3 class="text-2xl font-bold mb-2">2015</h3>
                    <p>Memulai operasi dengan pabrik pertama di Indonesia.</p>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="rounded-full bg-yellow-500 border-4 border-gray-900 h-8 w-8 z-10"></div>
                </div>
            </div>
        </div>
        
        <div class="mb-12 flex flex-col items-center timeline-item">
            <div class="flex flex-col md:flex-row items-center w-full mx-auto">
                <div class="md:w-1/2 px-8 py-4 bg-gray-800 rounded-lg shadow-lg">
                    <h3 class="text-2xl font-bold mb-2">2010</h3>
                    <p>Berdiri sebagai perusahaan lokal kecil dengan 5 karyawan.</p>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="rounded-full bg-yellow-500 border-4 border-gray-900 h-8 w-8 z-10"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection