<x-app-layout>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Dashboard') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <flux:card>
                <div class="space-y-4">
                    <flux:text>{{ __("Anda berhasil masuk!") }}</flux:text>
                    <div>
                        <flux:text variant="subtle">Peran Anda</flux:text>
                        <ul class="mt-2 list-disc list-inside text-zinc-900 dark:text-zinc-100 text-sm">
                            @foreach(auth()->user()->getRoleNames() as $role)
                                <li>{{ $role }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </flux:card>
        </div>
    </div>
</x-app-layout>
