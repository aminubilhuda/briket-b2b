@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center mb-8">Galeri</h1>
    
    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <!-- Gallery Item 1 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 2 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 3 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 4 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 5 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 6 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 7 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
        
        <!-- Gallery Item 8 -->
        <div class="overflow-hidden rounded-lg gallery-item">
            <div class="bg-gray-700 h-48 flex items-center justify-center">
                <span class="text-white">[Gallery Image/Video]</span>
            </div>
        </div>
    </div>
</div>
@endsection