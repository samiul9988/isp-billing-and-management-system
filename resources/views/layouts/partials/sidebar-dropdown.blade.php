{{-- Sidebar Dropdown Partial --}}
{{-- Usage: @include('layouts.partials.sidebar-dropdown', ['key' => 'module', 'label' => 'Module', 'icon' => '<svg>...', 'active_patterns' => ['pattern*'], 'links' => [['label' => 'Page', 'route' => 'route.name']]]) --}}

@php
$isActive = false;
foreach ($active_patterns as $pattern) {
    if (request()->is($pattern)) {
        $isActive = true;
        break;
    }
}
@endphp

<div x-data="{ open: {{ $isActive ? 'true' : 'false' }} }">
    <button @click="open = !open"
        class="sidebar-link w-full justify-between {{ $isActive ? 'active' : '' }}">
        <span class="flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $icon !!}</svg>
            <span>{{ $label }}</span>
        </span>
        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
    </button>
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="pl-10 pr-3 py-1 space-y-0.5">
        @foreach($links as $link)
            @php
                $subActive = request()->routeIs($link['route']);
            @endphp
            <a href="{{ route($link['route']) }}" class="block px-3 py-2 text-sm rounded-lg transition-colors {{ $subActive ? 'text-white bg-sidebar-active' : 'text-slate-400 hover:text-white hover:bg-sidebar-hover' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</div>
