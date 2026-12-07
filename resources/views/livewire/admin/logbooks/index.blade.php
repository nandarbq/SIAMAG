<div
    class="space-y-6"
    x-data
    x-effect="document.documentElement.classList.toggle('overflow-hidden', $wire.viewingId !== null)"
>
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Monitoring</p>
            <h1 class="page-title mt-1">Monitoring Logbook</h1>
            <p class="page-subtitle">Pantau aktivitas harian mahasiswa. Logbook bersifat read-only dan hanya dapat diubah oleh mahasiswa.</p>
        </div>
    </div>

    <div class="card card-body">
        <div class="grid gap-3 lg:grid-cols-[1fr_160px_160px]">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari nama, NIM, atau aktivitas..." class="input pl-10">
            </div>
            <input wire:model.live="dateFrom" type="date" class="input" title="Dari tanggal">
            <input wire:model.live="dateTo" type="date" class="input" title="Sampai tanggal">
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="divide-y divide-slate-100 sm:hidden">
            @forelse ($logbooks as $logbook)
                <div wire:key="logbook-card-{{ $logbook->id }}" class="space-y-3 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $logbook->user?->name ?? '-' }}</p>
                            <p class="text-[11px] text-slate-400">NIM {{ $logbook->user?->nim ?: '-' }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-medium text-slate-500">{{ $logbook->date?->translatedFormat('d M Y') }}</span>
                    </div>

                    <div class="rounded-xl bg-slate-50 px-3 py-2">
                        <p class="text-sm font-medium text-slate-700">{{ $logbook->activity }}</p>
                        @if ($logbook->attachment_path)
                            <a href="{{ route('logbook.photo', $logbook) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                <x-icon name="camera" class="h-3.5 w-3.5" />
                                Lihat dokumentasi
                            </a>
                        @endif
                    </div>

                    <button type="button" wire:click="openDetail({{ $logbook->id }})" class="btn-secondary btn-sm w-full">
                        <x-icon name="eye" class="h-4 w-4" />
                        Lihat detail
                    </button>
                </div>
            @empty
                <div class="px-4 py-12 text-center">
                    <x-icon name="book" class="mx-auto h-10 w-10 text-slate-300" />
                    <p class="mt-2 text-sm font-semibold text-slate-600">Tidak ada logbook</p>
                    <p class="mt-1 text-xs text-slate-500">Belum ada data pada filter yang dipilih.</p>
                </div>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto sm:block">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/60">
                    <tr>
                        <th class="table-th">Mahasiswa</th>
                        <th class="table-th">Tanggal</th>
                        <th class="table-th">Kegiatan</th>
                        <th class="table-th text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logbooks as $logbook)
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="table-td">
                                <p class="font-semibold text-slate-800">{{ $logbook->user?->name ?? '-' }}</p>
                                <p class="text-[11px] text-slate-400">NIM {{ $logbook->user?->nim ?: '-' }}</p>
                            </td>
                            <td class="table-td whitespace-nowrap">{{ $logbook->date?->translatedFormat('d M Y') }}</td>
                            <td class="table-td">
                                <p class="max-w-xs truncate font-medium text-slate-700">{{ $logbook->activity }}</p>
                                @if ($logbook->attachment_path)
                                    <a href="{{ route('logbook.photo', $logbook) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:text-brand-700">
                                        <x-icon name="camera" class="h-3.5 w-3.5" />
                                        Lihat dokumentasi
                                    </a>
                                @endif
                            </td>
                            <td class="table-td">
                                <div class="flex justify-center">
                                    <button type="button" wire:click="openDetail({{ $logbook->id }})" class="btn-ghost btn-sm">
                                        <x-icon name="eye" class="h-4 w-4" />
                                        Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12">
                                <div class="mx-auto flex max-w-sm flex-col items-center gap-2 text-center">
                                    <x-icon name="book" class="h-10 w-10 text-slate-300" />
                                    <p class="font-semibold text-slate-600">Tidak ada logbook</p>
                                    <p class="text-xs text-slate-500">Belum ada data pada filter yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logbooks->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $logbooks->links() }}
            </div>
        @endif
    </div>

    @if ($viewing)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-4">
            <div class="max-h-[calc(100dvh-1rem)] w-full max-w-2xl animate-fade-up overflow-y-auto overscroll-contain rounded-t-3xl bg-white pb-[env(safe-area-inset-bottom)] shadow-2xl sm:max-h-[calc(100dvh-2rem)] sm:rounded-3xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-5 sm:p-6">
                    <div>
                        <span class="text-xs text-slate-400">{{ $viewing->date?->translatedFormat('l, d F Y') }}</span>
                        <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $viewing->user?->name }}</h2>
                        <p class="text-sm text-slate-500">NIM {{ $viewing->user?->nim ?: '-' }}</p>
                    </div>
                    <button type="button" wire:click="closeDetail" class="btn-ghost px-2 py-2">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-5 p-5 sm:p-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Aktivitas</p>
                        <p class="mt-1 break-words text-sm font-semibold text-slate-900">{{ $viewing->activity }}</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Uraian Kegiatan</p>
                        <p class="mt-1 whitespace-pre-line break-words text-sm leading-relaxed text-slate-600">{{ $viewing->description }}</p>
                    </div>

                    @if ($viewing->attachment_path)
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Dokumentasi</p>
                            <a href="{{ route('logbook.photo', $viewing) }}" target="_blank" class="mt-2 block">
                                <img src="{{ route('logbook.photo', $viewing) }}" alt="Dokumentasi logbook" class="max-h-72 w-full rounded-xl bg-slate-50 object-contain ring-1 ring-slate-200">
                            </a>
                        </div>
                    @endif

                    <div class="border-t border-slate-100 pt-5">
                        <p class="text-xs text-slate-500">Logbook hanya dapat dilihat. Perubahan dilakukan oleh mahasiswa selama periode magang.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
