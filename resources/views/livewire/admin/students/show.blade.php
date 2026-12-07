<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div class="flex min-w-0 items-start gap-3">
            <a href="{{ route('admin.students') }}" class="btn-secondary mt-0.5 shrink-0 px-2.5 py-2">
                <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
            </a>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Profil Mahasiswa</p>
                <h1 class="page-title mt-1 break-words">{{ $student->name }}</h1>
                <p class="page-subtitle break-words">{{ $student->email }} · NIM {{ $student->maskedNim() ?? '-' }}</p>
            </div>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
            <button type="button" wire:click="toggleActive" class="btn-secondary w-full sm:w-auto">
                <x-icon :name="$student->is_active ? 'lock' : 'check-circle'" class="h-4 w-4" />
                {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
            </button>
            <a href="{{ route('admin.students.edit', $student) }}" class="btn-primary w-full sm:w-auto">
                <x-icon name="pencil" class="h-4 w-4" />
                Edit Profil
            </a>
        </div>
    </div>

    <section class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="card overflow-hidden">
            <div class="relative h-28 bg-slate-900">
                <div class="absolute inset-0 bg-[radial-gradient(500px_180px_at_20%_0%,rgba(59,130,246,0.5),transparent_70%)]"></div>
                <div class="absolute inset-0 bg-[radial-gradient(400px_160px_at_90%_100%,rgba(245,158,11,0.25),transparent_70%)]"></div>
            </div>
            <div class="relative px-5 pb-5">
                <div class="-mt-10 flex items-end justify-between gap-4">
                    <span class="inline-flex rounded-full bg-white p-1 shadow-lg ring-1 ring-slate-200/70">
                        <x-user-avatar :user="$student" size="xl" />
                    </span>
                    <div class="mb-1 flex flex-wrap items-center justify-end gap-1">
                        @if ($student->is_active)
                            <span class="badge-green">Akun Aktif</span>
                        @else
                            <span class="badge-slate">Nonaktif</span>
                        @endif
                        @if ($profile?->isCompleted())
                            <span class="badge-amber">Selesai</span>
                        @endif
                    </div>
                </div>

                <h2 class="mt-4 text-xl font-bold text-slate-900">{{ $student->name }}</h2>
                <p class="text-sm text-slate-500">{{ $profile?->institution ?? 'Institusi belum diisi' }}</p>
                @if ($profile?->group)
                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('admin.students', ['tab' => 'groups', 'group' => $profile->group->id]) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                            <x-icon name="building" class="h-3.5 w-3.5" />
                            {{ $profile->group->code }} · {{ $profile->group->name }}
                        </a>
                        @if ($profile->group->is_individual)
                            <span class="badge-slate badge-compact">Mandiri</span>
                        @endif
                    </div>
                @endif

                <div class="mt-5 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Jurusan</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">{{ $profile?->major ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Semester</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">{{ $profile?->semester ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">No. HP</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">{{ $student->phone ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Pembimbing Lapangan</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">{{ $profile?->field_supervisor ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-body">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Progres Magang</h2>
                    <p class="text-xs text-slate-500">{{ $profile?->start_date?->translatedFormat('d M Y') ?? '-' }} — {{ $profile?->end_date?->translatedFormat('d M Y') ?? '-' }}</p>
                </div>
                <span class="text-2xl font-bold text-brand-600">{{ $profile?->progressPercent() ?? 0 }}%</span>
            </div>
            <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-brand-700" style="width: {{ $profile?->progressPercent() ?? 0 }}%"></div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-xl bg-emerald-50 p-3">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-600">Hadir</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $hadir }}</p>
                </div>
                <div class="rounded-xl bg-amber-50 p-3">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-amber-600">Terlambat</p>
                    <p class="mt-1 text-2xl font-bold text-amber-700">{{ $terlambat }}</p>
                </div>
                <div class="rounded-xl bg-brand-50 p-3">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-brand-600">Izin / Sakit</p>
                    <p class="mt-1 text-2xl font-bold text-brand-700">{{ $izinSakit }}</p>
                </div>
                <div class="rounded-xl bg-violet-50 p-3">
                    <p class="text-[11px] font-bold uppercase tracking-wide text-violet-600">Progres Logbook</p>
                    <p class="mt-1 text-2xl font-bold text-violet-700">{{ $logbookProgress['percentage'] === null ? '—' : $logbookProgress['percentage'].'%' }}</p>
                </div>
            </div>

            @if ($profile)
                <div class="mt-5 flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2.5 text-xs text-slate-600">
                    <x-icon name="clock" class="h-4 w-4 text-brand-600" />
                    Sisa {{ $profile->remainingDays() }} hari magang
                </div>
            @endif
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.35fr_0.9fr]">
        <div class="card overflow-hidden">
            <div class="card-header">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Riwayat Absensi</h2>
                    <p class="mt-0.5 text-xs text-slate-500">10 data terakhir</p>
                </div>
                <a href="{{ route('admin.attendances') }}" class="btn-secondary btn-sm">Semua</a>
            </div>
            <div class="divide-y divide-slate-100 sm:hidden">
                @forelse ($attendances as $attendance)
                    <div class="flex items-center justify-between gap-3 px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-700">{{ $attendance->date?->translatedFormat('d M Y') }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-400">Masuk {{ $attendance->check_in_at?->format('H:i') ?? '-' }} · Pulang {{ $attendance->check_out_at?->format('H:i') ?? '-' }}</p>
                        </div>
                        <x-attendance-status-admin :status="$attendance->status" />
                    </div>
                @empty
                    <p class="px-4 py-10 text-center text-sm text-slate-500">Belum ada absensi.</p>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto sm:block">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/60">
                        <tr>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Masuk</th>
                            <th class="table-th">Pulang</th>
                            <th class="table-th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($attendances as $attendance)
                            <tr>
                                <td class="table-td font-medium text-slate-700">{{ $attendance->date?->translatedFormat('d M Y') }}</td>
                                <td class="table-td">{{ $attendance->check_in_at?->format('H:i') ?? '-' }}</td>
                                <td class="table-td">{{ $attendance->check_out_at?->format('H:i') ?? '-' }}</td>
                                <td class="table-td"><x-attendance-status-admin :status="$attendance->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state">Belum ada absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Logbook Terbaru</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Aktivitas harian</p>
                    </div>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($logbooks as $logbook)
                        <div class="px-5 py-3.5">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $logbook->activity }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $logbook->date?->translatedFormat('d M Y') }}</p>
                            @if ($logbook->attachment_path)
                                <a href="{{ route('logbook.photo', $logbook) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                    <x-icon name="camera" class="h-3.5 w-3.5" />
                                    Lihat foto
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="empty-state">Belum ada logbook.</p>
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Pengajuan Izin & Sakit</h2>
                        <p class="mt-0.5 text-xs text-slate-500">5 data terakhir</p>
                    </div>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($leaves as $leave)
                        <div class="px-5 py-3.5">
                            <p class="text-sm font-semibold text-slate-800">{{ $leave->type->label() }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $leave->periodLabel() }}
                                · {{ $leave->isOngoing() ? 'Berlangsung' : $leave->totalDays().' hari' }}
                            </p>
                        </div>
                    @empty
                        <p class="empty-state">Belum ada pengajuan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="card border-rose-200 bg-rose-50/40">
        <div class="card-body flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-sm font-bold text-rose-800">Hapus data mahasiswa</h2>
                <p class="mt-1 text-xs text-rose-600">Semua absensi, logbook, dan pengajuan terkait akan ikut terhapus permanen.</p>
            </div>
            <button
                type="button"
                @click="$dispatch('app-confirm', {
                    title: 'Hapus data mahasiswa?',
                    message: @js('Yakin ingin menghapus '.$student->name.'? Semua absensi, logbook, dan pengajuan terkait akan ikut terhapus permanen.'),
                    confirmLabel: 'Hapus mahasiswa',
                    workingLabel: 'Menghapus...',
                    onConfirm: () => $wire.delete(),
                })"
                class="btn-danger w-full sm:w-auto"
            >
                <x-icon name="trash" class="h-4 w-4" />
                Hapus Mahasiswa
            </button>
        </div>
    </section>
</div>
