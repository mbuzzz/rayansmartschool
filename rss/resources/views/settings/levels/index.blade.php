<x-app-layout>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Tingkat Akademik') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Navigation -->
                <div class="lg:col-span-1">
                    <flux:navlist>
                        <flux:navlist.item href="{{ route('settings.index') }}">Umum</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.types.index') }}">Tipe Sekolah</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.levels.index') }}" current>Tingkat Akademik</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.grading.index') }}">Sistem Penilaian</flux:navlist.item>
                    </flux:navlist>
                </div>

                <!-- Content -->
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <flux:card class="p-0">
                                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700">
                                    <form class="flex gap-3">
                                        <flux:input name="search" value="{{ $search }}" placeholder="Cari kode/nama" icon="magnifying-glass" class="w-full" />
                                        <flux:button type="submit">Cari</flux:button>
                                    </form>
                                </div>
                                
                                <flux:table>
                                    <flux:columns>
                                        <flux:column>Kode</flux:column>
                                        <flux:column>Nama</flux:column>
                                    </flux:columns>
                                    <flux:rows>
                                        @forelse($levels as $l)
                                            <flux:row>
                                                <flux:cell class="font-mono text-xs">{{ $l->code }}</flux:cell>
                                                <flux:cell>{{ $l->name }}</flux:cell>
                                            </flux:row>
                                        @empty
                                            <flux:row>
                                                <flux:cell colspan="2" class="text-center text-zinc-500 py-4">Belum ada data</flux:cell>
                                            </flux:row>
                                        @endforelse
                                    </flux:rows>
                                </flux:table>

                                @if($levels->hasPages())
                                    <div class="p-4 border-t border-zinc-200 dark:border-zinc-700">
                                        {{ $levels->links() }}
                                    </div>
                                @endif
                            </flux:card>
                        </div>
                        
                        <div>
                            <flux:card>
                                <form method="post" action="{{ route('settings.levels.store') }}" class="space-y-4">
                                    @csrf
                                    <flux:heading size="lg">Tambah Tingkat Baru</flux:heading>
                                    
                                    <flux:input name="code" label="Kode" value="{{ old('code') }}" required />
                                    <flux:input name="name" label="Nama" value="{{ old('name') }}" required />
                                    
                                    <div class="pt-2">
                                        <flux:button type="submit" variant="primary" class="w-full">Tambah</flux:button>
                                    </div>
                                </form>
                            </flux:card>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
