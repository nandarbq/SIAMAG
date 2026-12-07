<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Manajemen</p>
        <h1 class="page-title mt-1">Akun Administrator</h1>
        <p class="page-subtitle">Kelola akun yang memiliki akses penuh ke panel admin.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="flex items-center gap-3">
                <span class="stat-icon bg-sky-50 text-sky-600">
                    <x-icon name="shield" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Administrator</h2>
                    <p class="text-xs text-slate-500">Akun dengan akses penuh ke seluruh fitur manajemen.</p>
                </div>
            </div>
            <a href="{{ route('admin.admins.create') }}" class="btn-primary btn-sm w-full sm:w-auto">
                <x-icon name="plus" class="h-3.5 w-3.5" />
                Tambah Admin
            </a>
        </div>

        @if ($notice)
            <div class="mx-5 mt-4 rounded-xl border px-4 py-3 text-sm {{ $noticeType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-rose-200 bg-rose-50 text-rose-800' }}">
                {{ $notice }}
            </div>
        @endif

        <div class="divide-y divide-slate-100 sm:hidden">
            @forelse ($admins as $admin)
                <div wire:key="admin-card-{{ $admin->id }}" class="space-y-3 p-4">
                    <div class="flex items-start gap-3">
                        <x-user-avatar :user="$admin" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">
                                {{ $admin->name }}
                                @if ($admin->id === auth()->id())
                                    <span class="badge-slate badge-compact">Anda</span>
                                @endif
                            </p>
                            <p class="truncate text-xs text-slate-500">{{ $admin->email }}</p>
                        </div>
                        @if ($admin->is_active)
                            <span class="badge-green badge-compact">Aktif</span>
                        @else
                            <span class="badge-slate badge-compact">Nonaktif</span>
                        @endif
                    </div>

                    <p class="text-[11px] text-slate-400">Dibuat {{ $admin->created_at?->translatedFormat('d M Y') }}</p>
                    @error('admin_'.$admin->id) <p class="form-error">{{ $message }}</p> @enderror

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn-secondary btn-sm flex-1">
                            <x-icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                        <button type="button" wire:click="toggleActive({{ $admin->id }})" class="btn-secondary btn-sm flex-1">
                            {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="px-4 py-12 text-center text-sm text-slate-500">Belum ada akun administrator.</div>
            @endforelse
        </div>
        <div class="hidden overflow-x-auto sm:block">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/60">
                    <tr>
                        <th class="table-th">Administrator</th>
                        <th class="table-th">Status</th>
                        <th class="table-th">Dibuat</th>
                        <th class="table-th text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($admins as $admin)
                        <tr wire:key="admin-{{ $admin->id }}" class="transition hover:bg-slate-50/60">
                            <td class="table-td">
                                <div class="flex items-center gap-3">
                                    <x-user-avatar :user="$admin" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">
                                            {{ $admin->name }}
                                            @if ($admin->id === auth()->id())
                                                <span class="badge-slate badge-compact">Anda</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-xs text-slate-500">{{ $admin->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-td">
                                @if ($admin->is_active)
                                    <span class="badge-green">Aktif</span>
                                @else
                                    <span class="badge-slate">Nonaktif</span>
                                @endif
                                @error('admin_'.$admin->id) <p class="form-error">{{ $message }}</p> @enderror
                            </td>
                            <td class="table-td">{{ $admin->created_at?->translatedFormat('d M Y') }}</td>
                            <td class="table-td text-center">
                                <div class="flex flex-wrap justify-center gap-1">
                                    <a href="{{ route('admin.admins.edit', $admin) }}" class="btn-ghost btn-sm">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                        Edit
                                    </a>
                                    <button type="button" wire:click="toggleActive({{ $admin->id }})" class="btn-secondary btn-sm">
                                        {{ $admin->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada akun administrator.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $admins->links() }}
            </div>
        @endif
    </div>
</div>
