@php
    $compact = $compact ?? false;
    $quizSafe = $quizSafe ?? false;
@endphp

@if ($compact)
    <button
        type="button"
        @if($quizSafe) data-quiz-safe @endif
        onclick="window.toggleLearnCheckTheme()"
        x-data="{ mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light' }"
        @learncheck-theme-changed.window="mode = $event.detail.theme"
        class="{{ $quizSafe ? 'quiz-safe ' : '' }}inline-flex items-center gap-2 px-3 py-2 rounded-xl border lc-border bg-[var(--surface-elevated)] hover:border-flame-500/50 text-xs font-semibold lc-text-primary transition cursor-pointer"
        title="Ganti Mode Terang / Gelap"
        aria-label="Ganti Mode Tema"
    >
        <svg x-show="mode === 'light'" x-cloak class="w-4 h-4 text-flame-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4"></circle>
            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"></path>
        </svg>
        <svg x-show="mode === 'dark'" class="w-4 h-4 text-flame-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
        </svg>
        <span x-text="mode === 'dark' ? 'Dark' : 'Light'" class="hidden sm:inline"></span>
    </button>
@else
    {{-- Finovo Segmented Dual-Mode Pill Switcher (Light | Dark) --}}
    <div
        x-data="{ mode: document.documentElement.classList.contains('dark') ? 'dark' : 'light' }"
        @learncheck-theme-changed.window="mode = $event.detail.theme"
        class="grid grid-cols-2 gap-1 p-1 rounded-xl border lc-border bg-[var(--surface-elevated)]"
    >
        <button
            type="button"
            @if($quizSafe) data-quiz-safe @endif
            @click="window.setLearnCheckTheme('light')"
            :class="mode === 'light'
                ? 'bg-white text-[#171412] shadow-sm font-semibold'
                : 'lc-text-secondary hover:lc-text-primary'"
            class="{{ $quizSafe ? 'quiz-safe ' : '' }}flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 text-flame-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4"></circle>
                <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"></path>
            </svg>
            <span>Light</span>
        </button>

        <button
            type="button"
            @if($quizSafe) data-quiz-safe @endif
            @click="window.setLearnCheckTheme('dark')"
            :class="mode === 'dark'
                ? 'bg-[#241E1A] text-[#FAF7F5] shadow-sm font-semibold border border-white/10'
                : 'lc-text-secondary hover:lc-text-primary'"
            class="{{ $quizSafe ? 'quiz-safe ' : '' }}flex items-center justify-center gap-1.5 py-1.5 px-2.5 rounded-lg text-xs transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 text-flame-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
            </svg>
            <span>Dark</span>
        </button>
    </div>
@endif
