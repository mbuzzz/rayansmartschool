<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header>
        <flux:heading size="lg">{{ __('Ubah Kata Sandi') }}</flux:heading>
        <flux:text variant="subtle">{{ __('Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.') }}</flux:text>
    </header>

    <form wire:submit="updatePassword" class="mt-6 space-y-6">
        <div>
            <flux:input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" label="{{ __('Kata Sandi Saat Ini') }}" autocomplete="current-password" />
        </div>

        <div>
            <flux:input wire:model="password" id="update_password_password" name="password" type="password" label="{{ __('Kata Sandi Baru') }}" autocomplete="new-password" />
        </div>

        <div>
            <flux:input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" label="{{ __('Konfirmasi Kata Sandi') }}" autocomplete="new-password" />
        </div>

        <div class="flex items-center gap-4">
            <flux:button type="submit" variant="primary">{{ __('Simpan') }}</flux:button>

            <x-action-message class="me-3" on="password-updated">
                {{ __('Tersimpan.') }}
            </x-action-message>
        </div>
    </form>
</section>
