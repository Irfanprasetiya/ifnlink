@props([
    'label',
    'route',
    'icon' => null,
    'active' => null,
    'locked' => false,
    'badge' => null,
    'isExpired' => null,
])

@php
    $isActive = $active ? request()->routeIs($active) : false;

    if ($locked && is_null($isExpired)) {
        $isExpired = (bool) (auth()->user()?->tenant?->is_expired ?? false);
    }

    $href = $locked ? ($isExpired ? route('status.langganan') : route('upgrade')) : route($route);
@endphp

<li>
    <a href="{{ $href }}"
        class="flex items-center p-2.5 sm:p-3 lg:p-2.5 rounded-xl transition-colors duration-100
        @if ($locked) opacity-65 hover:opacity-100 text-gray-500 hover:bg-blue-50 hover:text-blue-700 font-medium
        @elseif ($isActive)
            bg-[#1d62fb] text-white font-semibold
        @else
            text-gray-700 hover:bg-[#1d62fb] hover:text-white font-medium @endif">

        @if ($icon)
            <div class="shrink-0 w-5 h-5 sm:w-6 sm:h-6 lg:w-5 lg:h-5 flex items-center justify-center">
                @include('components.icons.' . $icon)
            </div>
        @endif

        <span class="ml-3 sm:ml-3.5 text-[13px] sm:text-sm lg:text-[15px]">{{ $label }}</span>

        @if ($badge)
            <span
                class="text-[9px] sm:text-[10px] lg:text-[11px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold ml-auto shrink-0 tracking-wide">
                {{ $badge }}
            </span>
        @elseif ($locked)
            <svg class="w-4 h-4 sm:w-5 sm:h-5 lg:w-4 lg:h-4 ml-auto text-gray-400 shrink-0" fill="none"
                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v2" />
            </svg>
        @endif
    </a>
</li>
