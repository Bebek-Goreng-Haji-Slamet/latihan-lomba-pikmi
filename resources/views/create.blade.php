{{-- resources/views/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Donasi Makanan - HarvestHero')

@section('content')
<div class="min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-4">
                Tambah <span class="bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">Donasi Makanan</span>
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                Lengkapi informasi di bawah ini untuk menambahkan surplus makanan yang dapat diselamatkan. 
                Setiap donasi Anda berarti menyelamatkan nyawa.
            </p>
        </div>
        
        <!-- Progress Indicator -->
        <div x-data="{ currentStep: 1 }" class="mb-12">
            <div class="glass-effect rounded-3xl p-8 shadow-lg border border-white/50">
                <div class="flex items-center justify-between mb-6">
                    <!-- Step 1 -->
                    <div class="flex items-center flex-1">
                        <div 
                            :class="currentStep >= 1 ? 'bg-emerald-500' : 'bg-slate-300'"
                            class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold shadow-lg transition-all duration-300"
                        >
                            1
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="font-semibold text-slate-800">Info Makanan</p>
                            <p class="text-xs text-slate-600">Detail donasi</p>
                        </div>
                    </div>
                    <div :class="currentStep >= 2 ? 'bg-emerald-500' : 'bg-slate-300'" class="h-1 flex-1 mx-4 rounded transition-all duration-300"></div>
                    
                    <!-- Step 2 -->
                    <div class="flex items-center flex-1">
                        <div 
                            :class="currentStep >= 2 ? 'bg-emerald-500' : 'bg-slate-300'"
                            class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold shadow-lg transition-all duration-300"
                        >
                            2
                        </div>
                        <div class="ml-4 flex-1">
                            <p class="font-semibold text-slate-800">Lokasi & Waktu</p>
                            <p class="text-xs text-slate-600">Penjemputan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form -->
        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Main Form Card -->
            <div class="glass-effect rounded-3xl shadow-xl border border-white/50 overflow-hidden">
                <div class="p-8 md:p-10">
                    
                    <!-- Section 1: Basic Info -->
                    <div class="space-y-6 mb-10">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-800">Informasi Makanan</h2>
                        </div>
                        
                        <!-- Image Upload -->
                        <div x-data="{ imagePreview: null }">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Foto Makanan</label>
                            <div class="relative">
                                <div 
                                    @click="$refs.fileInput.click()"
                                    class="border-2 border-dashed border-slate-300 rounded-3xl p-8 text-center hover:border-emerald-500 hover:bg-emerald-50/50 transition-all duration-300 cursor-pointer group"
                                >
                                    <template x-if="!imagePreview">
                                        <div>
                                            <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-slate-700 font-medium mb-1">Klik untuk upload foto</p>
                                            <p class="text-sm text-slate-500">PNG, JPG hingga 5MB</p>
                                        </div>
                                    </template>
                                    <template x-if="imagePreview">
                                        <div>
                                            <img :src="imagePreview" class="max-h-64 mx-auto rounded-2xl shadow-lg">
                                            <p class="text-sm text-emerald-600 font-medium mt-4">Klik untuk mengganti foto</p>
                                        </div>
                                    </template>
                                </div>
                                <input 
                                    type="file" 
                                    name="image" 
                                    x-ref="fileInput"
                                    @change="imagePreview = URL.createObjectURL($event.target.files[0])"
                                    accept="image/*"
                                    class="hidden"
                                >
                            </div>
                            <p class="text-xs text-slate-500 mt-2">* Pastikan foto makanan terlihat jelas dan menarik</p>
                        </div>
                        
                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-semibold text-slate-700 mb-3">
                                Nama Makanan <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="title" 
                                name="title" 
                                required
                                placeholder="Contoh: Nasi Box Ayam Penyet Premium"
                                class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 placeholder-slate-400 font-medium"
                            >
                        </div>
                        
                        <!-- Provider & Quantity -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="provider_name" class="block text-sm font-semibold text-slate-700 mb-3">
                                    Nama Provider <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="provider_name" 
                                    name="provider_name" 
                                    required
                                    placeholder="Contoh: Hotel Santika Jakarta"
                                    class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 placeholder-slate-400 font-medium"
                                >
                            </div>
                            
                            <div>
                                <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-3">
                                    Jumlah Porsi <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        type="number" 
                                        id="quantity" 
                                        name="quantity" 
                                        required
                                        min="1"
                                        placeholder="150"
                                        class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 placeholder-slate-400 font-medium"
                                    >
                                    <span class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500 font-medium">porsi</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-3">
                                Status Awal <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="status" 
                                name="status" 
                                required
                                class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 font-medium appearance-none bg-white"
                                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 1.25rem center; background-size: 1.25em; padding-right: 3rem;"
                            >
                                <option value="Available" selected>Available - Tersedia untuk diklaim</option>
                                <option value="In Transit">In Transit - Dalam perjalanan</option>
                                <option value="Distributed">Distributed - Sudah tersalurkan</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Divider -->
                    <div class="border-t-2 border-slate-200 my-10"></div>
                    
                    <!-- Section 2: Location & Time -->
                    <div class="space-y-6">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-slate-800">Lokasi & Waktu Penjemputan</h2>
                        </div>
                        
                        <!-- Location -->
                        <div>
                            <label for="location" class="block text-sm font-semibold text-slate-700 mb-3">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="location" 
                                name="location" 
                                required
                                rows="3"
                                placeholder="Contoh: Jl. Sudirman No. 45, Jakarta Pusat, DKI Jakarta 10220"
                                class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 placeholder-slate-400 font-medium resize-none"
                            ></textarea>
                        </div>
                        
                        <!-- Expiry Time -->
                        <div>
                            <label for="expiry_time" class="block text-sm font-semibold text-slate-700 mb-3">
                                Batas Waktu Kadaluarsa <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                id="expiry_time" 
                                name="expiry_time" 
                                required
                                class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 font-medium"
                            >
                            <p class="text-xs text-slate-500 mt-2">* Tentukan batas waktu maksimal makanan layak konsumsi</p>
                        </div>
                        
                        <!-- Additional Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-3">
                                Catatan Tambahan (Opsional)
                            </label>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                rows="4"
                                placeholder="Tambahkan informasi penting seperti kondisi makanan, instruksi khusus penjemputan, atau detail lainnya..."
                                class="w-full px-5 py-4 border-2 border-slate-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all text-slate-800 placeholder-slate-400 font-medium resize-none"
                            ></textarea>
                        </div>
                    </div>
                    
                    <!-- Info Box -->
                    <div class="mt-8 bg-emerald-50 border-l-4 border-emerald-500 p-6 rounded-2xl">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-bold text-emerald-900 mb-2">Komitmen Keamanan Pangan</h4>
                                <p class="text-sm text-emerald-800 leading-relaxed">
                                    Dengan menambahkan donasi makanan, Anda menjamin bahwa makanan yang disumbangkan layak konsumsi, 
                                    bebas dari kontaminasi, dan memenuhi standar keamanan pangan. Mari bersama wujudkan Indonesia Zero Hunger!
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Form Footer -->
                <div class="px-8 md:px-10 py-6 bg-slate-50/80 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                    <div class="flex items-center space-x-2 text-sm text-slate-600">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Data Anda aman dan terenkripsi</span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('dashboard') }}" class="px-8 py-3 border-2 border-slate-300 text-slate-700 font-semibold rounded-2xl hover:bg-slate-50 transition-all duration-300">
                            Batal
                        </a>
                        <button 
                            type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-bold rounded-2xl shadow-lg hover:shadow-emerald-300 transition-all duration-300 hover:scale-105 flex items-center space-x-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Publikasikan Donasi</span>
                        </button>
                    </div>
                </div>
            </div>
            
        </form>
        
        <!-- Help Section -->
        <div class="mt-8 glass-effect rounded-3xl p-6 shadow-lg border border-white/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">Butuh bantuan?</p>
                        <p class="text-sm text-slate-600">Tim kami siap membantu Anda 24/7</p>
                    </div>
                </div>
                <a href="#" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-lg">
                    Hubungi Kami
                </a>
            </div>
        </div>
        
    </div>
</div>
@endsection
