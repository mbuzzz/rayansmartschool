<x-app-layout>
    <x-slot name="header">
        <flux:heading size="xl" level="1">{{ __('Pengaturan Sekolah') }}</flux:heading>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Navigation -->
                <div class="lg:col-span-1">
                    <flux:navlist>
                        <flux:navlist.item href="{{ route('settings.index') }}" current>Umum</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.types.index') }}">Tipe Sekolah</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.levels.index') }}">Tingkat Akademik</flux:navlist.item>
                        <flux:navlist.item href="{{ route('settings.grading.index') }}">Sistem Penilaian</flux:navlist.item>
                    </flux:navlist>
                </div>

                <!-- Form Content -->
                <div class="lg:col-span-3">
                    <flux:card>
                        <form method="post" action="{{ route('settings.store') }}" class="space-y-6">
                            @csrf
                            <flux:input name="school_name" value="{{ old('school_name', $general->value['school_name'] ?? '') }}" label="Nama Sekolah" required />
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <flux:select name="school_type_id" label="Tipe Sekolah">
                                        <option value="">Pilih</option>
                                        @foreach($types as $t)
                                            <option value="{{ $t->id }}" @selected(old('school_type_id', $general->value['school_type_id'] ?? null) == $t->id)>{{ $t->name }}</option>
                                        @endforeach
                                    </flux:select>
                                    @error('school_type_id')<div class="text-sm text-red-500 mt-1">{{ $message }}</div>@enderror
                                </div>
                                
                                <div>
                                    <flux:select name="academic_level_id" label="Tingkat Akademik">
                                        <option value="">Pilih</option>
                                        @foreach($levels as $l)
                                            <option value="{{ $l->id }}" @selected(old('academic_level_id', $general->value['academic_level_id'] ?? null) == $l->id)>{{ $l->name }}</option>
                                        @endforeach
                                    </flux:select>
                                    @error('academic_level_id')<div class="text-sm text-red-500 mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div>
                                <flux:select name="grading_system_id" label="Sistem Penilaian">
                                    <option value="">Pilih</option>
                                    @foreach($gradings as $g)
                                        <option value="{{ $g->id }}" @selected(old('grading_system_id', $general->value['grading_system_id'] ?? null) == $g->id)>{{ $g->name }}</option>
                                    @endforeach
                                </flux:select>
                                @error('grading_system_id')<div class="text-sm text-red-500 mt-1">{{ $message }}</div>@enderror
                            </div>
                            
                            <flux:input name="locale" value="{{ old('locale', $general->value['locale'] ?? app()->getLocale()) }}" label="Bahasa" placeholder="id atau en" />

                            <div class="flex items-center gap-3 pt-2">
                                <flux:button type="submit" variant="primary">Simpan</flux:button>
                            </div>
                        </form>
                    </flux:card>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
