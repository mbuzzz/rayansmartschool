<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6">
    <header>
        <flux:heading size="lg">{{ __('Hapus Akun') }}</flux:heading>
        <flux:text variant="subtle">{{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum menghapus akun Anda, harap unduh data atau informasi yang ingin Anda simpan.') }}</flux:text>
    </header>

    <flux:modal.trigger name="delete-profile">
        <flux:button variant="danger">{{ __('Hapus Akun') }}</flux:button>
    </flux:modal.trigger>

    <flux:modal name="delete-profile" class="md:w-96">
        <form wire:submit="deleteUser" class="p-6 space-y-4">
            <div>
                <flux:heading size="lg">{{ __('Apakah Anda yakin ingin menghapus akun ini?') }}</flux:heading>
                <flux:text variant="subtle" class="mt-2">{{ __('Setelah akun Anda dihapus, semua datanya akan hilang selamanya. Masukkan kata sandi Anda untuk mengonfirmasi.') }}</flux:text>
            </div>

            <flux:input wire:model="password" id="password" name="password" type="password" label="{{ __('Kata Sandi') }}" placeholder="{{ __('Kata Sandi') }}" />

            <div class="mt-6 flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button variant="ghost">{{ __('Batal') }}</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="danger">{{ __('Hapus Akun') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</section>
