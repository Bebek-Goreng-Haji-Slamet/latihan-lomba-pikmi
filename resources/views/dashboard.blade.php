{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard - HarvestHero')

@section('content')
<div class="min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-2">
                        Dashboard {{ auth()->user()->isAdmin() ? 'Admin' : 'Donasi' }}
                    </h1>
                    <p class="text-lg text-slate-600">
                        @if(auth()->user()->isAdmin())
                            Kelola semua donasi dan user dalam sistem
                        @else
                            Kelola dan pantau donasi makanan Anda
                        @endif
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-gradient-to-r from-slate-500 to-slate-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-slate-300 transition-all duration-300 hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Kelola User</span>
                        </a>
                    @endif
                    <a href="{{ route('create') }}" class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-emerald-300 transition-all duration-300 hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Tambah Donasi</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 font-medium mb-1">Total Donasi</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $stats['total'] }}</p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 font-medium mb-1">Tersedia</p>
                        <p class="text-3xl font-bold text-emerald-600">{{ $stats['available'] }}</p>
                    </div>
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 font-medium mb-1">Dalam Transit</p>
                        <p class="text-3xl font-bold text-amber-600">{{ $stats['in_transit'] }}</p>
                    </div>
                    <div class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="glass-effect rounded-3xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 font-medium mb-1">Tersalurkan</p>
                        <p class="text-3xl font-bold text-slate-600">{{ $stats['distributed'] }}</p>
                    </div>
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter & Search Section -->
        <div class="glass-effect rounded-3xl shadow-lg border border-white/50 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-200">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0 gap-4">
                    <!-- Tabs / Status Filter -->
                    <div class="flex items-center space-x-2 p-1 bg-slate-100 rounded-2xl">
                        <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'all'])) }}" 
                           class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 {{ (!request('status') || request('status') == 'all') ? 'bg-white shadow-md' : 'hover:bg-slate-50' }}">
                            Semua
                        </a>
                        <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'Available'])) }}" 
                           class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 {{ request('status') == 'Available' ? 'bg-white shadow-md' : 'hover:bg-slate-50' }}">
                            Tersedia
                        </a>
                        <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'In Transit'])) }}" 
                           class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 {{ request('status') == 'In Transit' ? 'bg-white shadow-md' : 'hover:bg-slate-50' }}">
                            Transit
                        </a>
                        <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'Distributed'])) }}" 
                           class="px-6 py-2 rounded-xl font-semibold text-sm transition-all duration-200 {{ request('status') == 'Distributed' ? 'bg-white shadow-md' : 'hover:bg-slate-50' }}">
                            Tersalurkan
                        </a>
                    </div>
                    
                    <!-- Search -->
                    <div class="relative flex items-center space-x-2">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari donasi makanan..."
                            class="w-full md:w-80 pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                        >
                        <svg class="absolute left-4 top-3.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        @if(request('search'))
                            <a href="{{ route('dashboard', request()->except('search')) }}" class="text-slate-400 hover:text-slate-600" title="Clear search">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
            
            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Makanan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Provider</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Donatur</th>
                            @endif
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kadaluarsa</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($donations as $donation)
                        <tr class="hover:bg-emerald-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $donation->image_url }}" alt="{{ $donation->title }}" class="w-12 h-12 rounded-xl object-cover shadow-md">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ Str::limit($donation->title, 40) }}</p>
                                        <p class="text-sm text-slate-500">ID: #FD{{ str_pad($donation->id, 3, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $donation->provider_name }}</td>
                            @if(auth()->user()->isAdmin())
                                <td class="px-6 py-4 text-slate-700">{{ $donation->user->name }}</td>
                            @endif
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800">{{ number_format($donation->quantity) }}</span>
                                <span class="text-sm text-slate-500">porsi</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($donation->status === 'Available')
                                    <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                        <span>{{ $donation->status }}</span>
                                    </span>
                                @elseif($donation->status === 'In Transit')
                                    <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-xl text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                                        <span>{{ $donation->status }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-xl text-xs font-semibold bg-slate-100 text-slate-800 border border-slate-300">
                                        <span class="w-2 h-2 bg-slate-500 rounded-full"></span>
                                        <span>{{ $donation->status }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $donation->expiry_time->diffForHumans() }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ Str::limit($donation->location, 30) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('show', $donation->id) }}" class="p-2 hover:bg-emerald-100 rounded-xl transition-colors group" title="Lihat Detail">
                                        <svg class="w-5 h-5 text-slate-600 group-hover:text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if(auth()->user()->isAdmin() || $donation->user_id === auth()->id())
                                        <a href="{{ route('edit', $donation->id) }}" class="p-2 hover:bg-amber-100 rounded-xl transition-colors group" title="Edit">
                                            <svg class="w-5 h-5 text-slate-600 group-hover:text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('delete', $donation->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus donasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 hover:bg-red-100 rounded-xl transition-colors group" title="Hapus">
                                                <svg class="w-5 h-5 text-slate-600 group-hover:text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <div>
                                        <p class="text-lg font-semibold text-slate-600">Tidak ada donasi ditemukan</p>
                                        <p class="text-sm text-slate-500 mt-1">
                                            @if(request('search'))
                                                Coba ubah kata kunci pencarian Anda
                                            @else
                                                Mulai dengan menambahkan donasi makanan pertama Anda
                                            @endif
                                        </p>
                                    </div>
                                    @if(!request('search'))
                                        <a href="{{ route('create') }}" class="mt-4 inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-emerald-500 to-emerald-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-emerald-300 transition-all duration-300 hover:scale-105">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            <span>Tambah Donasi</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($donations->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                {{ $donations->links() }}
            </div>
            @endif
        </div>
        
    </div>
</div>
@endsection
