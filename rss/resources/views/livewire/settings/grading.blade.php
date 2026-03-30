<div>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Sistem Penilaian') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Navigation -->
                <div class="md:col-span-1">
                    <flux:navlist>
                        <flux:navlist.item href="{{ route('settings.index') }}">Umum</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.types.index') }}">Tipe Sekolah</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.levels.index') }}">Tingkat Akademik</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.grading.index') }}" current>Sistem Penilaian</flux:navlist.item>
                    </flux:navlist>
                </div>

                <!-- Content -->
                <div class="md:col-span-3">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <flux:card class="p-0">
                                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700">
                                    <flux:input wire:model.live.debounce.300ms="search" placeholder="Cari kode/nama" icon="magnifying-glass" class="w-full" />
                                </div>
                                
                                <flux:table>
                                    <flux:columns>
                                        <flux:column>Kode</flux:column>
                                        <flux:column>Nama</flux:column>
                                        <flux:column>Skema</flux:column>
                                    </flux:columns>
                                    <flux:rows>
                                        @forelse($gradings as $g)
                                            <flux:row>
                                                <flux:cell class="font-mono text-xs">{{ $g->code }}</flux:cell>
                                                <flux:cell>{{ $g->name }}</flux:cell>
                                                <flux:cell class="text-zinc-500 text-sm truncate max-w-xs">{{ json_encode($g->schema) }}</flux:cell>
                                            </flux:row>
                                        @empty
                                            <flux:row>
                                                <flux:cell colspan="3" class="text-center text-zinc-500 py-4">Belum ada data</flux:cell>
                                            </flux:row>
                                        @endforelse
                                    </flux:rows>
                                </flux:table>

                                @if($gradings->hasPages())
                                    <div class="p-4 border-t border-zinc-200 dark:border-zinc-700">
                                        {{ $gradings->links() }}
                                    </div>
                                @endif
                            </flux:card>
                        </div>
                        
                        <div>
                            <flux:card>
                                <form wire:submit="save" class="space-y-4">
                                    <flux:heading size="lg">Tambah Sistem Baru</flux:heading>
                                    
                                    <flux:input wire:model="code" label="Kode" required />
                                    <flux:input wire:model="name" label="Nama" required />
                                    
                                    <div>
                                        <flux:textarea wire:model="schema" label="Skema (JSON)" placeholder='{"min":0,"max":100,"passing":75}' rows="4" />
                                        <div class="flex items-center gap-3 mt-2">
                                            <flux:button size="sm" variant="ghost" wire:click="formatJson">Format JSON</flux:button>
                                        </div>
                                    </div>
                                    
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
</div>
