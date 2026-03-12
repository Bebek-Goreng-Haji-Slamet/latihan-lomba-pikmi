{{-- resources/views/components/modal.blade.php --}}
@props([
    'name' => 'modal',
    'title' => 'Modal Title',
    'maxWidth' => '2xl'
])

@php
    $maxWidthClasses = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        '5xl' => 'max-w-5xl',
    ];
    $maxWidthClass = $maxWidthClasses[$maxWidth] ?? $maxWidthClasses['2xl'];
@endphp

<div 
    x-data="{ show: false, name: '{{ $name }}' }"
    x-show="show"
    x-on:open-modal.window="show = ($event.detail.name === name)"
    x-on:close-modal.window="show = false"
    x-on:keydown.escape.window="show = false"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
>
    <!-- Backdrop -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="show = false"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"
    ></div>
    
    <!-- Modal Container -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div 
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
            class="relative glass-effect rounded-3xl shadow-2xl w-full {{ $maxWidthClass }} border border-white/50"
        >
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-slate-200">
                <h3 class="text-2xl font-bold text-slate-800">{{ $title }}</h3>
                <button 
                    @click="show = false"
                    class="p-2 hover:bg-slate-100 rounded-xl transition-colors duration-200 group"
                >
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                {{ $slot }}
            </div>
            
            <!-- Footer (Optional) -->
            @isset($footer)
                <div class="flex items-center justify-end space-x-3 p-6 border-t border-slate-200 bg-slate-50/50 rounded-b-3xl">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

<script>
    function openModal(name) {
        window.dispatchEvent(new CustomEvent('open-modal', { detail: { name } }));
    }
    
    function closeModal() {
        window.dispatchEvent(new CustomEvent('close-modal'));
    }
</script>
