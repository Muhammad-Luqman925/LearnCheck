<section class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-flame-500">Arsip Evaluasi</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold lc-text-primary mt-0.5">Riwayat & Analisis 4-Tier</h1>
            <p class="text-sm lc-text-secondary mt-1">
                Telusuri laporan diagnostik setiap sesi kuis, unduh laporan PDF, atau cek posisi klasemen per kuis.
            </p>
        </div>
        <a href="{{ route('mahasiswa.kuis') }}" class="lc-btn-primary !text-xs self-start sm:self-auto">
            <span>+ Ikuti Kuis Baru</span>
        </a>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase tracking-wider lc-text-muted bg-[var(--surface-elevated)] border-b lc-border">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Judul Kuis</th>
                        <th class="px-6 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-6 py-3.5 font-semibold">Soal & Durasi</th>
                        <th class="px-6 py-3.5 font-semibold">Diagnosis 4-Tier</th>
                        <th class="px-6 py-3.5 font-semibold">Standing</th>
                        <th class="px-6 py-3.5 font-semibold text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y lc-border">
                    @forelse ($sessions as $session)
                        @php
                            $catClass = match($session['category_color'] ?? 'gray') {
                                'green' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/25',
                                'yellow' => 'bg-amber-500/15 text-amber-500 border-amber-500/25',
                                'orange' => 'bg-orange-500/15 text-orange-500 border-orange-500/25',
                                'red' => 'bg-red-500/15 text-red-500 border-red-500/25',
                                default => 'bg-stone-500/15 lc-text-secondary border-stone-500/20',
                            };
                        @endphp
                        <tr class="hover:bg-[var(--surface-elevated)]/60 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold lc-text-primary">{{ $session['judul'] ?? 'Kuis Diagnostik' }}</p>
                                <span class="text-xs {{ $session['status_color'] === 'green' ? 'text-emerald-500' : 'text-amber-500' }}">
                                    ● {{ $session['status'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 lc-text-secondary">{{ $session['tanggal'] }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold lc-text-primary">{{ $session['jumlah_pertanyaan'] }} soal</p>
                                <p class="text-xs lc-text-muted">{{ $session['durasi'] ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if (!empty($session['is_finished']))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $catClass }}">
                                        <span>{{ $session['category'] }}</span>
                                        <span class="opacity-75">· {{ $session['mastery_percent'] }}%</span>
                                    </span>
                                @else
                                    <span class="text-xs lc-text-muted">Menunggu selesai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if (!empty($session['rank']) && !empty($session['quiz_id']))
                                    <a href="{{ route('mahasiswa.standings', ['quiz_id' => $session['quiz_id']]) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-flame-500/15 text-flame-500 hover:bg-flame-500/25 transition">
                                        <span>#{{ $session['rank'] }}</span>
                                        @if ($session['rank'] === 1) <span>👑</span> @endif
                                    </a>
                                @else
                                    <span class="text-xs lc-text-muted">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('mahasiswa.hasil-kuis.detail', ['session' => $session['id']]) }}"
                                       class="lc-btn-primary !py-1.5 !px-3.5 !text-xs">
                                        Detail Analisis
                                    </a>
                                    @if (!empty($session['is_finished']))
                                        <a href="{{ route('mahasiswa.hasil-kuis.cetak', $session['id']) }}"
                                           target="_blank" rel="noopener noreferrer"
                                           class="lc-btn-secondary !py-1.5 !px-3 !text-xs"
                                           title="Unduh Laporan PDF">
                                            PDF
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center lc-text-secondary">
                                Belum ada hasil evaluasi kuis yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
