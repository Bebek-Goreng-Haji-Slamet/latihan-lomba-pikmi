{{-- resources/views/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Donasi - HarvestHero')

@section('content')
<div class="min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm mb-8">
            <a href="{{ route('index') }}" class="text-slate-500 hover:text-emerald-600 transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-emerald-600 transition-colors">Dashboard</a>
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-slate-800 font-medium">Detail Donasi</span>
        </nav>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Image Section -->
                <div class="glass-effect rounded-3xl overflow-hidden shadow-xl border border-white/50">
                    <div class="relative h-96 bg-gradient-to-br from-slate-200 to-slate-300">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=1200&q=80" alt="Nasi Box Ayam Penyet Premium" class="w-full h-full object-cover">
                        
                        <!-- Status Badge -->
                        <div class="absolute top-6 right-6">
                            <span class="inline-flex items-center space-x-2 px-5 py-3 rounded-2xl text-sm font-semibold backdrop-blur-md bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Available</span>
                            </span>
                        </div>
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                        
                        <!-- Bottom Info -->
                        <div class="absolute bottom-6 left-6 right-6">
                            <p class="text-white/90 text-sm font-medium mb-2">ID Donasi: #FD001</p>
                            <h1 class="text-4xl font-bold text-white mb-3">Nasi Box Ayam Penyet Premium</h1>
                        </div>
                    </div>
                </div>
                
                <!-- Info Cards Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="glass-effect rounded-2xl p-5 shadow-lg border border-white/50 text-center">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <p class="text-3xl font-bold text-slate-800">150</p>
                        <p class="text-sm text-slate-600 mt-1">Porsi</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-5 shadow-lg border border-white/50 text-center">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-2xl font-bold text-slate-800">6 Jam</p>
                        <p class="text-sm text-slate-600 mt-1">Sisa Waktu</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-5 shadow-lg border border-white/50 text-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-lg font-bold text-slate-800">Jakarta</p>
                        <p class="text-sm text-slate-600 mt-1">Lokasi</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-5 shadow-lg border border-white/50 text-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-lg font-bold text-slate-800">Hari Ini</p>
                        <p class="text-sm text-slate-600 mt-1">Dibuat</p>
                    </div>
                </div>
                
                <!-- Description Section -->
                <div class="glass-effect rounded-3xl p-8 shadow-lg border border-white/50">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4 flex items-center space-x-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Deskripsi Lengkap</span>
                    </h2>
                    <div class="prose prose-slate max-w-none">
                        <p class="text-slate-700 leading-relaxed text-lg mb-4">
                            Paket nasi box premium dengan menu ayam penyet yang masih dalam kondisi sangat baik dan higienis. 
                            Makanan ini merupakan sisa dari acara gathering perusahaan yang tidak terpakai.
                        </p>
                        <p class="text-slate-700 leading-relaxed text-lg mb-4">
                            Setiap box berisi nasi putih, ayam goreng penyet dengan sambal terasi pilihan, lalapan segar 
                            (timun, kol, kemangi), tempe goreng, dan tahu goreng. Dikemas dengan standar food grade dan 
                            masih dalam keadaan panas/hangat.
                        </p>
                        
                        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-5 rounded-xl mt-6">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <h4 class="font-bold text-emerald-800 mb-1">Standar Keamanan Pangan</h4>
                                    <p class="text-emerald-700 text-sm">Makanan telah melewati quality control dan dijamin aman untuk dikonsumsi. Disimpan pada suhu yang tepat sesuai standar BPOM.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Provider Section -->
                <div class="glass-effect rounded-3xl p-8 shadow-lg border border-white/50">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center space-x-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Informasi Provider</span>
                    </h2>
                    
                    <div class="flex items-start space-x-6">
                        <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                            <span class="text-3xl font-bold text-white">HS</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-slate-800 mb-2">Hotel Santika Jakarta</h3>
                            <p class="text-slate-600 mb-4">Hotel bintang 4 yang berkomitmen untuk mengurangi food waste dan berkontribusi pada program SDG 2.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div class="flex items-center space-x-2 text-slate-700">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="text-sm">+62 21 1234 5678</span>
                                </div>
                                <div class="flex items-center space-x-2 text-slate-700">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-sm">donasi@santika.co.id</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-slate-200">
                                <div class="flex items-center space-x-4 text-sm">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <span class="font-semibold text-slate-700">4.9</span>
                                    </div>
                                    <span class="text-slate-600">•</span>
                                    <span class="text-slate-600">127 Donasi Terdistribusi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Location Map Section -->
                <div class="glass-effect rounded-3xl overflow-hidden shadow-lg border border-white/50">
                    <div class="p-6 border-b border-slate-200">
                        <h2 class="text-2xl font-bold text-slate-800 flex items-center space-x-2">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Lokasi Penjemputan</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="bg-slate-200 rounded-2xl h-64 flex items-center justify-center mb-4">
                            <!-- Placeholder for Map -->
                            <div class="text-center">
                                <svg class="w-16 h-16 text-slate-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                <p class="text-slate-500 font-medium">Interactive Map Here</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-slate-800 text-lg">Jl. Sudirman No. 45, Jakarta Pusat</p>
                                <p class="text-slate-600 text-sm mt-1">DKI Jakarta 10220, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Status Timeline -->
                <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50 sticky top-24">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Status Distribusi</h3>
                    
                    <div class="space-y-6">
                        <!-- Timeline Item 1 - Active -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 pb-6 border-l-2 border-emerald-500 -ml-[21px] pl-8">
                                <p class="font-semibold text-slate-800">Donasi Tersedia</p>
                                <p class="text-sm text-slate-600 mt-1">Menunggu relawan untuk mengklaim</p>
                                <p class="text-xs text-emerald-600 font-medium mt-2">Status Aktif</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 2 - Pending -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-slate-200 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 pb-6 border-l-2 border-slate-200 -ml-[21px] pl-8">
                                <p class="font-semibold text-slate-600">Dalam Transit</p>
                                <p class="text-sm text-slate-500 mt-1">Sedang dalam perjalanan</p>
                            </div>
                        </div>
                        
                        <!-- Timeline Item 3 - Pending -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-slate-200 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 -ml-[21px] pl-8">
                                <p class="font-semibold text-slate-600">Tersalurkan</p>
                                <p class="text-sm text-slate-500 mt-1">Berhasil didistribusikan</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Action Card -->
                <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Ambil Aksi</h3>
                    
                    <div class="space-y-3">
                        <button class="w-full px-6 py-4 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-emerald-300 transition-all duration-300 hover:scale-105 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Klaim Donasi</span>
                        </button>
                        
                        <button class="w-full px-6 py-3 border-2 border-emerald-500 text-emerald-700 font-semibold rounded-2xl hover:bg-emerald-50 transition-all duration-300 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            <span>Bagikan</span>
                        </button>
                        
                        <button class="w-full px-6 py-3 border-2 border-slate-300 text-slate-700 font-semibold rounded-2xl hover:bg-slate-50 transition-all duration-300 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span>Simpan</span>
                        </button>
                    </div>
                </div>
                
                <!-- Expiry Warning -->
                <div class="glass-effect rounded-3xl p-6 shadow-lg border border-amber-300 bg-amber-50/50">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="font-bold text-amber-900 mb-1">Perhatian Waktu!</h4>
                            <p class="text-sm text-amber-800 leading-relaxed">Makanan ini memiliki masa kadaluarsa dalam <span class="font-bold">6 jam</span>. Segera klaim untuk memastikan distribusi tepat waktu.</p>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
        
    </div>
</div>
@endsection
