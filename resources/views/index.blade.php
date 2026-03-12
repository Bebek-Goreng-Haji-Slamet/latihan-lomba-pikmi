{{-- resources/views/index.blade.php --}}
@extends('layouts.app')

@section('title', 'HarvestHero - Selamatkan Makanan, Selamatkan Nyawa')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-40 right-10 w-96 h-96 bg-emerald-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-20 left-1/2 w-80 h-80 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-25 animate-blob animation-delay-4000"></div>
    </div>
    
    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="space-y-8">
            <!-- Badge -->
            <div class="inline-flex items-center space-x-2 px-6 py-3 glass-effect rounded-full text-sm font-semibold text-emerald-700 border border-emerald-200 shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Mendukung SDG 2: Zero Hunger</span>
            </div>
            
            <!-- Main Headline -->
            <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                <span class="bg-gradient-to-r from-emerald-600 via-emerald-700 to-emerald-900 bg-clip-text text-transparent">
                    Selamatkan Makanan,
                </span>
                <br>
                <span class="text-slate-800">Selamatkan Nyawa</span>
            </h1>
            
            <!-- Description -->
            <p class="text-xl md:text-2xl text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Platform distribusi makanan yang menghubungkan surplus pangan dari restoran & hotel ke masyarakat yang membutuhkan. 
                <span class="font-semibold text-emerald-700">Bersama kita wujudkan Indonesia tanpa kelaparan.</span>
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="{{ route('create') }}" class="group px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-emerald-300 transition-all duration-300 hover:scale-105 flex items-center space-x-2">
                    <span>Donasi Makanan Sekarang</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                <a href="{{ route('dashboard') }}" class="px-8 py-4 glass-effect text-slate-700 font-bold rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 border border-white/50">
                    Lihat Dashboard
                </a>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-16 max-w-4xl mx-auto">
                <div class="glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50">
                    <div class="text-5xl font-bold bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">{{ number_format($stats['total_portions'] ?? 0) }}</div>
                    <p class="text-slate-600 font-medium mt-2">Porsi Terselamatkan</p>
                </div>
                <div class="glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50">
                    <div class="text-5xl font-bold bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">{{ $stats['total_donors'] ?? 0 }}</div>
                    <p class="text-slate-600 font-medium mt-2">Mitra Donatur</p>
                </div>
                <div class="glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50">
                    <div class="text-5xl font-bold bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">{{ $stats['total_distributed'] ?? 0 }}</div>
                    <p class="text-slate-600 font-medium mt-2">Tersalurkan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center space-y-4 mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800">Donasi Makanan <span class="bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">Terbaru</span></h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Surplus makanan yang siap diselamatkan dan didistribusikan ke masyarakat yang membutuhkan.</p>
        </div>
        
        <!-- Project Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($donations as $donation)
                <x-card 
                    :title="$donation->title"
                    :provider="$donation->provider_name"
                    :quantity="$donation->quantity"
                    :status="$donation->status"
                    :image="$donation->image_url"
                    :expiry="$donation->expiry_time"
                    :location="$donation->location"
                    :id="$donation->id"
                />
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-slate-600 text-lg">Belum ada donasi makanan.</p>
                </div>
            @endforelse
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="{{ route('dashboard') }}" class="inline-block px-10 py-4 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-emerald-300 transition-all duration-300 hover:scale-105">
                Lihat Semua Donasi
            </a>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-20 bg-gradient-to-br from-slate-50 to-emerald-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-4 mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-800">Cara Kerja <span class="bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">HarvestHero</span></h2>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Tiga langkah mudah untuk menyelamatkan makanan dan membantu sesama.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="relative glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50 group">
                <div class="absolute -top-6 left-8 w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">1</div>
                <div class="mt-8 space-y-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Upload Surplus</h3>
                    <p class="text-slate-600 leading-relaxed">Restoran/hotel mengunggah informasi surplus makanan yang tersedia beserta lokasi dan masa berlaku.</p>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="relative glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50 group">
                <div class="absolute -top-6 left-8 w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">2</div>
                <div class="mt-8 space-y-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Relawan Klaim</h3>
                    <p class="text-slate-600 leading-relaxed">Relawan atau LSM mengklaim makanan tersebut untuk dijemput dan didistribusikan ke masyarakat.</p>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="relative glass-effect rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 border border-white/50 group">
                <div class="absolute -top-6 left-8 w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">3</div>
                <div class="mt-8 space-y-4">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Distribusi Berhasil</h3>
                    <p class="text-slate-600 leading-relaxed">Makanan tersalurkan ke masyarakat yang membutuhkan. Status real-time dapat dipantau melalui dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative glass-effect rounded-3xl p-12 md:p-16 shadow-2xl border border-white/50 text-center overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23059669\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
            </div>
            
            <div class="relative z-10 space-y-6">
                <h2 class="text-4xl md:text-5xl font-bold text-slate-800">Siap Menjadi <span class="bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">Hero?</span></h2>
                <p class="text-xl text-slate-600 max-w-2xl mx-auto">Bergabunglah dengan ribuan mitra yang telah menyelamatkan jutaan porsi makanan. Bersama kita wujudkan Indonesia tanpa kelaparan.</p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    <a href="{{ route('create') }}" class="px-10 py-4 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-bold rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-emerald-300 transition-all duration-300 hover:scale-105">
                        Mulai Donasi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
