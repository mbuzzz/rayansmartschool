<x-app-layout>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Sistem Penilaian') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Navigation -->
                <div class="lg:col-span-1">
                    <flux:navlist>
                        <flux:navlist.item href="{{ route('settings.index') }}">Umum</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.types.index') }}">Tipe Sekolah</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.levels.index') }}">Tingkat Akademik</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.grading.index') }}" current>Sistem Penilaian</flux:navlist.item>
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
                        
                        <div x-data="{
                            schema: '',
                            error: '',
                            validate() { if (! this.schema) { this.error=''; return; } try{ JSON.parse(this.schema); this.error=''; } catch(e){ this.error='Format JSON tidak valid'; } },
                            format() { try{ this.schema = JSON.stringify(JSON.parse(this.schema), null, 2); this.error=''; } catch(e){ this.error='Format JSON tidak valid'; } }
                        }" x-on:input.debounce.300ms="validate()">
                            <flux:card>
                                <form method="post" action="{{ route('settings.grading.store') }}" class="space-y-4">
                                    @csrf
                                    <flux:heading size="lg">Tambah Sistem Baru</flux:heading>
                                    
                                    <flux:input name="code" label="Kode" value="{{ old('code') }}" required />
                                    <flux:input name="name" label="Nama" value="{{ old('name') }}" required />
                                    
                                    <div>
                                        <flux:textarea name="schema" label="Skema (JSON)" x-model="schema" placeholder='{"min":0,"max":100,"passing":75}' rows="4" :invalid="error ? 'true' : 'false'" />
                                        <div class="flex items-center gap-3 mt-2">
                                            <flux:button size="sm" variant="ghost" x-on:click="format()">Format JSON</flux:button>
                                        </div>
                                        <template x-if="error">
                                            <div class="text-sm text-red-500 mt-1" x-text="error"></div>
                                        </template>
                                        @error('schema')<div class="text-sm text-red-500 mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    
                                    <div class="pt-2">
                                        <flux:button type="submit" variant="primary" class="w-full" x-bind:disabled="error !== ''">Tambah</flux:button>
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
