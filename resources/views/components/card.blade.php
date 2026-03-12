{{-- resources/views/components/card.blade.php --}}
@props([
    'title' => '',
    'provider' => '',
    'quantity' => 0,
    'status' => 'Available',
    'image' => '',
    'expiry' => '',
    'location' => '',
    'id' => null
])

@php
    $statusColors = [
        'Available' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'In Transit' => 'bg-amber-100 text-amber-800 border-amber-300',
        'Distributed' => 'bg-slate-100 text-slate-800 border-slate-300',
    ];
    $statusColor = $statusColors[$status] ?? $statusColors['Available'];
    
    $statusIcons = [
        'Available' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'In Transit' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
        'Distributed' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
    ];
    $statusIcon = $statusIcons[$status] ?? $statusIcons['Available'];
@endphp

<div class="group relative glass-effect rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 hover:scale-[1.02] border border-white/50">
    <!-- Image Section -->
    <div class="relative h-56 overflow-hidden bg-gradient-to-br from-slate-200 to-slate-300">
        @if($image)
            <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        @endif
        
        <!-- Status Badge -->
        <div class="absolute top-4 right-4">
            <span class="inline-flex items-center space-x-2 px-4 py-2 rounded-2xl text-xs font-semibold backdrop-blur-md border {{ $statusColor }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $statusIcon !!}
                </svg>
                <span>{{ $status }}</span>
            </span>
        </div>
        
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
    </div>
    
    <!-- Content Section -->
    <div class="p-6 space-y-4">
        <!-- Title -->
        <h3 class="text-xl font-bold text-slate-800 line-clamp-2 group-hover:text-emerald-600 transition-colors duration-300">
            {{ $title }}
        </h3>
        
        <!-- Provider Info -->
        <div class="flex items-center space-x-2 text-slate-600">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span class="text-sm font-medium">{{ $provider }}</span>
        </div>
        
        <!-- Quantity & Location -->
        <div class="grid grid-cols-2 gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ $quantity }}</p>
                    <p class="text-xs text-slate-500">Porsi</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">{{ \Carbon\Carbon::parse($expiry)->diffForHumans() }}</p>
                    <p class="text-xs text-slate-500">Kadaluarsa</p>
                </div>
            </div>
        </div>
        
        <!-- Location -->
        <div class="flex items-start space-x-2 text-slate-600 pt-2 border-t border-slate-200">
            <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p class="text-sm line-clamp-2">{{ $location }}</p>
        </div>
        
        <!-- Progress Bar (for Distributed status) -->
        @if($status === 'Distributed')
            <div class="space-y-2">
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Progres Distribusi</span>
                    <span class="font-semibold">100%</span>
                </div>
                <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full transition-all duration-1000" style="width: 100%"></div>
                </div>
            </div>
        @elseif($status === 'In Transit')
            <div class="space-y-2">
                <div class="flex justify-between text-xs text-slate-600">
                    <span>Progres Distribusi</span>
                    <span class="font-semibold">65%</span>
                </div>
                <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-amber-500 to-amber-600 rounded-full transition-all duration-1000" style="width: 65%"></div>
                </div>
            </div>
        @endif
        
        <!-- Action Button -->
        @if($id)
            <a href="{{ route('show', $id) }}" class="mt-4 block w-full text-center px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-emerald-300 transition-all duration-300 hover:scale-105">
                Lihat Detail
            </a>
        @endif
    </div>
</div>
