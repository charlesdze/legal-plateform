@props(['active' => false, 'icon' => 'grid', 'label' => '', 'href' => '#'])

@php
$classes = ($active)
    ? 'flex items-center gap-4 p-4 bg-indigo-600/10 border border-indigo-500/30 text-indigo-400 rounded-2xl shadow-lg transition-all group'
    : 'flex items-center gap-4 p-4 text-slate-500 hover:text-white hover:bg-slate-800/40 border border-transparent hover:border-slate-700/50 rounded-2xl transition-all group';
@endphp

<a href="{{ $href }}" class="{{ $classes }}">
    <div class="flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
        @if($icon === 'grid')
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
        @elseif($icon === 'folder')
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
        @else
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
        @endif
    </div>
    <span class="hidden lg:block text-[10px] uppercase font-black tracking-[0.25em] italic">{{ $label }}</span>
</a>