<?php

namespace App\Livewire\Admin\Settings;

use App\Enums\UserRole;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Akun Administrator')]
class AdminAccounts extends Component
{
    use WithPagination;

    public string $notice = '';

    public string $noticeType = 'success';

    public function toggleActive(int $userId): void
    {
        $admin = $this->findAdmin($userId);

        if ($admin->id === auth()->id()) {
            $this->addError('admin_'.$admin->id, 'Tidak dapat mengubah status akun sendiri.');

            return;
        }

        if ($admin->is_active && ! $this->hasOtherActiveAdmin($admin->id)) {
            $this->addError('admin_'.$admin->id, 'Minimal harus ada satu akun administrator aktif.');

            return;
        }

        $admin->update(['is_active' => ! $admin->is_active]);

        $this->notice = $admin->is_active
            ? 'Akun administrator diaktifkan.'
            : 'Akun administrator dinonaktifkan.';
        $this->noticeType = 'success';
    }

    public function render()
    {
        return view('livewire.admin.settings.admin-accounts', [
            'admins' => User::query()
                ->where('role', UserRole::Admin)
                ->orderBy('name')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    private function findAdmin(int $userId): User
    {
        return User::query()
            ->whereKey($userId)
            ->where('role', UserRole::Admin)
            ->firstOrFail();
    }

    private function hasOtherActiveAdmin(int $exceptUserId): bool
    {
        return User::query()
            ->where('role', UserRole::Admin)
            ->where('is_active', true)
            ->whereKeyNot($exceptUserId)
            ->exists();
    }
}
