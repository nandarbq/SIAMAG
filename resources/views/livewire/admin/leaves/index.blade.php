<div
    class="space-y-6"
    x-data
    x-effect="document.documentElement.classList.toggle('overflow-hidden', $wire.reviewingId !== null)"
>
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Monitoring</p>
        <h1 class="page-title mt-1">Izin & Sakit</h1>
        <p class="page-subtitle">Pantau pengajuan izin/sakit mahasiswa. Pengajuan langsung tercatat otomatis tanpa persetujuan admin.</p>
    </div>

    <div class="card card-body">
        <div class="grid gap-3 md:grid-cols-[1fr_180px]">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari nama, NIM, atau alasan..." class="input pl-10">
            </div>
            <select wire:model.live="type" class="input">
                <option value="">Semua jenis</option>
                @foreach ($types as $typeOption)
                    <option value="{{ $typeOption->value }}">{{ $typeOption->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="divide-y divide-slate-100 sm:hidden">
            @forelse ($leaves as $leave)
                <div wire:key="leave-card-{{ $leave->id }}" class="space-y-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $leave->user?->name ?? '-' }}</p>
                            <p class="text-[11px] text-slate-400">NIM {{ $leave->user?->nim ?: '-' }}</p>
                        </div>
                        <span class="shrink-0 {{ $leave->type === \App\Enums\LeaveType::Izin ? 'badge-blue' : 'badge-amber' }}">{{ $leave->type->label() }}</span>
                    </div>

                    <div class="rounded-xl bg-slate-50 px-3 py-2 text-xs">
                        <p class="font-medium text-slate-700">{{ $leave->periodLabel() }}</p>
                        <p class="mt-0.5 text-slate-400">{{ $leave->isOngoing() ? 'Berlangsung' : $leave->totalDays().' hari' }}</p>
                    </div>

                    <p class="text-xs leading-relaxed text-slate-600">{{ $leave->reason }}</p>

                    <button type="button" wire:click="openReview({{ $leave->id }})" class="btn-secondary btn-sm w-full">
                        <x-icon name="eye" class="h-4 w-4" />
                        Lihat detail
                    </button>
                </div>
            @empty
                <div class="px-4 py-12 text-center">
                    <x-icon name="calendar" class="mx-auto h-10 w-10 text-slate-300" />
                    <p class="mt-2 text-sm font-semibold text-slate-600">Tidak ada pengajuan</p>
                    <p class="mt-1 text-xs text-slate-500">Belum ada pengajuan tercatat pada filter yang dipilih.</p>
                </div>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto sm:block">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/60">
                    <tr>
                        <th class="table-th">Mahasiswa</th>
                        <th class="table-th">Jenis</th>
                        <th class="table-th">Periode</th>
                        <th class="table-th">Alasan</th>
                        <th class="table-th text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($leaves as $leave)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="table-td">
                                <p class="font-semibold text-slate-800">{{ $leave->user?->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">NIM {{ $leave->user?->nim ?: '-' }}</p>
                            </td>
                            <td class="table-td">
                                <span class="{{ $leave->type === \App\Enums\LeaveType::Izin ? 'badge-blue' : 'badge-amber' }}">{{ $leave->type->label() }}</span>
                            </td>
                            <td class="table-td">
                                <p class="whitespace-nowrap text-sm font-medium text-slate-700">{{ $leave->periodLabel() }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $leave->isOngoing() ? 'Berlangsung' : $leave->totalDays().' hari' }}
                                </p>
                            </td>
                            <td class="table-td">
                                <p class="max-w-xs truncate text-sm text-slate-600">{{ $leave->reason }}</p>
                            </td>
                            <td class="table-td">
                                <div class="flex justify-center">
                                    <button type="button" wire:click="openReview({{ $leave->id }})" class="btn-ghost btn-sm">
                                        <x-icon name="eye" class="h-4 w-4" />
                                        Detail
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12">
                                <div class="mx-auto flex max-w-sm flex-col items-center gap-2 text-center">
                                    <x-icon name="calendar" class="h-10 w-10 text-slate-300" />
                                    <p class="font-semibold text-slate-600">Tidak ada pengajuan</p>
                                    <p class="text-xs text-slate-500">Belum ada pengajuan tercatat pada filter yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leaves->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>

    @if ($reviewing)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-4">
            <div class="max-h-[calc(100dvh-1rem)] w-full max-w-lg animate-fade-up overflow-y-auto overscroll-contain rounded-t-3xl bg-white p-5 pb-[calc(1.25rem+env(safe-area-inset-bottom))] shadow-2xl sm:max-h-[calc(100dvh-2rem)] sm:rounded-3xl sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Detail Pengajuan</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $reviewing->user?->name }}</p>
                    </div>
                    <button type="button" wire:click="closeReview" class="btn-ghost px-2 py-2">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <div class="mt-5 space-y-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Jenis</p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">{{ $reviewing->type->label() }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Durasi</p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">{{ $reviewing->totalDays() }} hari</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Mulai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">{{ $reviewing->start_date?->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Selesai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                {{ $reviewing->isOngoing() ? 'Masih berlangsung' : $reviewing->end_date?->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Alasan</p>
                        <p class="mt-1 whitespace-pre-line break-words text-sm leading-relaxed text-slate-600">{{ $reviewing->reason }}</p>
                    </div>

                    @if ($reviewing->attachment_path)
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Lampiran</p>
                            <a href="{{ route('leave.attachment', $reviewing) }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 hover:text-brand-700">
                                <x-icon name="document" class="h-4 w-4" />
                                Lihat lampiran
                            </a>
                        </div>
                    @endif

                    <p class="text-xs text-slate-400">Dicatat {{ $reviewing->created_at?->translatedFormat('d M Y H:i') }}</p>

                    <div class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="closeReview" class="btn-secondary">Tutup</button>
                        <button
                            type="button"
                            wire:click="cancel({{ $reviewing->id }})"
                            wire:confirm="Batalkan pengajuan izin/sakit ini? Data absensi otomatis yang terkait juga akan disesuaikan."
                            class="btn-danger"
                        >
                            Batalkan Pengajuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
