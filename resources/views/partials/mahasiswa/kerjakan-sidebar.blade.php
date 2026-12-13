@php
    $topicName = $topic->name ?? $topic->title ?? $session->currentTopic()?->name ?? 'Topik Fisika';
    $qIndex = $currentIndex ?? ($session->answers->count() + 1);
    $tNum = $currentTopicNumber ?? (($session->current_topic_index ?? 0) + 1);
    $tTotal = max(1, $totalTopics ?? count($session->topic_order ?? [1]));
    $progressPct = min(100, max(8, round(($tNum / $tTotal) * 100)));
    $userInitials = \App\Services\QuizStandingService::buildInitials($user->name ?? 'LC');
@endphp

<header x-data="{ showProfile: false }" class="sticky top-3 z-40">
    <div class="glass-hud rounded-2xl px-4 sm:px-5 py-3.5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            {{-- Left: Brand + Quiz & Topic Info --}}
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-flame-500 to-flame-700 flex items-center justify-center shrink-0 shadow-md shadow-flame-500/30">
                    <img src="{{ asset('images/logo.svg') }}" alt="LearnCheck" class="w-5 h-5 brightness-0 invert">
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-flame-500">
                            Soal #{{ $qIndex }}
                        </span>
                        <span class="text-xs lc-text-muted">•</span>
                        <span class="text-xs font-semibold lc-text-secondary truncate">
                            Topik {{ $tNum }}/{{ $tTotal }}: <strong class="lc-text-primary">{{ $topicName }}</strong>
                        </span>
                    </div>
                    <p class="text-sm font-bold lc-text-primary truncate">
                        {{ $quiz->title ?? 'Evaluasi Diagnostik Fisika Adaptif' }}
                    </p>
                </div>
            </div>

            {{-- Right: Exam Guard + Timer + Student Pill + Theme Switch --}}
            <div class="flex items-center gap-2 sm:gap-2.5 ml-auto">
                {{-- Exam Guard Badge --}}
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold bg-emerald-500/15 text-emerald-500 border border-emerald-500/25">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Exam Guard</span>
                </span>

                {{-- Countdown Timer Pill --}}
                <div id="timerPill" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl border lc-border bg-[var(--surface-elevated)]">
                    <svg class="w-4 h-4 text-flame-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                    <span id="timer" class="font-mono font-extrabold text-sm tracking-wider lc-text-primary">
                        {{ gmdate('H:i:s', max(0, (int) ($remainingTime ?? 0))) }}
                    </span>
                </div>

                {{-- Student Identity Trigger (quiz-safe) --}}
                <div class="relative">
                    <button
                        type="button"
                        data-quiz-safe
                        @click="showProfile = !showProfile"
                        class="quiz-safe inline-flex items-center gap-2 px-2.5 py-1.5 rounded-xl border lc-border bg-[var(--surface-elevated)] hover:border-flame-500/40 transition cursor-pointer"
                        title="Identitas Peserta"
                    >
                        <span class="w-6 h-6 rounded-lg bg-flame-500 text-white text-[11px] font-bold flex items-center justify-center">
                            {{ $userInitials }}
                        </span>
                        <span class="hidden sm:inline text-xs font-semibold lc-text-primary max-w-[110px] truncate">
                            {{ $user->name ?? 'Peserta' }}
                        </span>
                    </button>

                    {{-- Glass Popover Identity --}}
                    <div
                        x-show="showProfile"
                        x-cloak
                        @click.outside="showProfile = false"
                        x-transition
                        class="absolute right-0 mt-2 w-64 glass-panel p-4 text-xs space-y-2 z-50"
                    >
                        <p class="font-extrabold text-sm lc-text-primary">{{ $user->name ?? 'Peserta' }}</p>
                        <p class="lc-text-muted">NIM/NISN: <strong class="lc-text-primary">{{ $user->nim ?? '-' }}</strong></p>
                        <div class="pt-2 border-t lc-border space-y-1 lc-text-secondary">
                            <p>Institusi: <span class="lc-text-primary font-medium">{{ $user->university ?? '-' }}</span></p>
                            <p>Bidang Studi: <span class="lc-text-primary font-medium">{{ $user->major->name ?? '-' }}</span></p>
                            <p>Kelas: <span class="lc-text-primary font-medium">{{ $user->class->name ?? '-' }}</span></p>
                        </div>
                    </div>
                </div>

                {{-- Theme Switcher (quiz-safe) --}}
                @include('partials.shared.theme-toggle', ['compact' => true, 'quizSafe' => true])
            </div>
        </div>

        {{-- Adaptive Topic Segmented Progress Bar --}}
        <div class="w-full h-1.5 rounded-full bg-[var(--surface-elevated)] overflow-hidden">
            <div class="h-full rounded-full bg-gradient-to-r from-flame-500 to-amber-400 transition-all duration-500"
                 style="width: {{ $progressPct }}%"></div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let remainingSeconds = parseInt(@json((int) ($remainingTime ?? 0)), 10);
    const timerDisplay = document.getElementById('timer');
    const timerPill = document.getElementById('timerPill');

    function updateTimer() {
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            if (window.quizDisableNavigationProtection) {
                window.quizDisableNavigationProtection();
            }
            const form = document.getElementById('quizForm');
            const allChecked = form
                && form.querySelector('input[name="selected_answer"]:checked')
                && form.querySelector('input[name="confidence_concept"]:checked')
                && form.querySelector('input[name="selected_reason"]:checked')
                && form.querySelector('input[name="confidence_reason"]:checked');

            if (allChecked) {
                form.submit();
            } else if (window.quizFinishUrl) {
                window.location.href = window.quizFinishUrl;
            }
            return;
        }

        if (remainingSeconds <= 300 && timerPill) {
            timerPill.classList.add('border-red-500/50', 'bg-red-500/10');
        }

        const hours = Math.floor(remainingSeconds / 3600);
        const minutes = Math.floor((remainingSeconds % 3600) / 60);
        const seconds = remainingSeconds % 60;

        if (timerDisplay) {
            timerDisplay.textContent =
                `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        }

        remainingSeconds--;
    }

    updateTimer();
    const interval = setInterval(updateTimer, 1000);
});
</script>
