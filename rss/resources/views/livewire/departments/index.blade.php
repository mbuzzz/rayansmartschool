<div>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Departemen') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex gap-4 items-center w-full sm:w-auto">
                    <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari kode atau nama..." class="flex-1 sm:w-64" />
                    <flux:select wire:model.live="perPage" class="w-24">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </flux:select>
                </div>

                <flux:modal.trigger name="create-department">
                    <flux:button variant="primary" icon="plus" class="w-full sm:w-auto">Tambah Departemen</flux:button>
                </flux:modal.trigger>
            </div>

            <flux:card class="p-0">
                <flux:table>
                    <flux:columns>
                        <flux:column sortable :sorted="$sort === 'code'" :direction="$dir" wire:click="sortBy('code')">Kode</flux:column>
                        <flux:column sortable :sorted="$sort === 'name'" :direction="$dir" wire:click="sortBy('name')">Nama</flux:column>
                        <flux:column>Metas (JSON)</flux:column>
                    </flux:columns>
                    
                    <flux:rows>
                        @forelse ($departments as $dept)
                            <flux:row>
                                <flux:cell class="font-mono text-xs">{{ $dept->code }}</flux:cell>
                                <flux:cell>{{ $dept->name }}</flux:cell>
                                <flux:cell class="text-zinc-500 text-sm truncate max-w-xs" title="{{ json_encode($dept->metas) }}">{{ json_encode($dept->metas) }}</flux:cell>
                            </flux:row>
                        @empty
                            <flux:row>
                                <flux:cell colspan="3" class="text-center text-zinc-500 py-4">Belum ada data departemen.</flux:cell>
                            </flux:row>
                        @endforelse
                    </flux:rows>
                </flux:table>

                @if($departments->hasPages())
                    <div class="p-4 border-t border-zinc-200 dark:border-zinc-700">
                        {{ $departments->links() }}
                    </div>
                @endif
            </flux:card>
        </div>
    </div>

    <!-- Modal Tambah Departemen -->
    <flux:modal name="create-department" class="md:w-[32rem]">
        <form wire:submit="save" class="space-y-6">
            <div>
                <flux:heading size="lg">Tambah Departemen</flux:heading>
                <flux:text variant="subtle">Masukkan detail departemen baru di bawah ini.</flux:text>
            </div>

            <div class="space-y-4">
                <flux:input wire:model="code" label="Kode" placeholder="Contoh: IPA" required />
                <flux:input wire:model="name" label="Nama Departemen" placeholder="Contoh: Ilmu Pengetahuan Alam" required />
                <flux:textarea wire:model="metas" label="Metas (opsional dalam JSON)" placeholder='{"kepala_dept": "Bpk. Budi"}' />
            </div>

            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
