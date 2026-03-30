<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        @fluxAppearance

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data x-on:keydown.window.ctrl.b="$dispatch('flux-sidebar-toggle')" class="min-h-screen bg-white dark:bg-zinc-800 antialiased font-sans">
        <flux:sidebar sticky collapsible="true" class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
            <flux:sidebar.header>
                <flux:sidebar.brand
                    href="/"
                    name="{{ config('app.name') }}"
                />
                <flux:sidebar.collapse />
            </flux:sidebar.header>

            <flux:sidebar.search placeholder="Cari..." />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="home" href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')">Dashboard</flux:sidebar.item>
                @role('Admin|Kurikulum')
                <flux:sidebar.item icon="document-text" href="{{ route('departments.index') }}" :current="request()->routeIs('departments.*')">Departemen</flux:sidebar.item>
                @endrole
                @role('Admin|Super Admin')
                <flux:sidebar.item icon="cog-6-tooth" href="{{ route('settings.index') }}" :current="request()->routeIs('settings.*')">Pengaturan</flux:sidebar.item>
                @endrole
            </flux:sidebar.nav>

            <flux:sidebar.group expandable heading="Data Master" class="grid">
                @role('Admin|Kurikulum')
                <flux:sidebar.item href="{{ route('departments.index') }}">Departemen</flux:sidebar.item>
                @endrole
                @role('Admin')
                <flux:sidebar.item href="#">Pengguna</flux:sidebar.item>
                @endrole
            </flux:sidebar.group>

            <flux:sidebar.spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="cog-6-tooth" href="{{ route('settings.index') }}">Pengaturan</flux:sidebar.item>
                <flux:sidebar.item icon="information-circle" href="#">Bantuan</flux:sidebar.item>
            </flux:sidebar.nav>

            <flux:dropdown position="top" align="start" class="max-lg:hidden">
                <flux:sidebar.profile name="{{ auth()->user()->name ?? 'User' }}" />
                <flux:menu>
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item icon="arrow-right-start-on-rectangle" as="button" type="submit" class="w-full">Keluar</flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <flux:header class="block! bg-white lg:bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
            <flux:navbar class="lg:hidden w-full">
                <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                <flux:spacer />
                <flux:dropdown position="top" align="start">
                    <flux:profile />
                    <flux:menu>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item icon="arrow-right-start-on-rectangle" as="button" type="submit" class="w-full">Keluar</flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </flux:navbar>

            <flux:navbar scrollable>
                <flux:navbar.item href="{{ route('dashboard') }}" :current="request()->routeIs('dashboard')">Dashboard</flux:navbar.item>
                <flux:navbar.item href="{{ route('departments.index') }}" :current="request()->routeIs('departments.*')">Departemen</flux:navbar.item>
                @role('Admin|Super Admin')
                <flux:navbar.item href="{{ route('settings.index') }}" :current="request()->routeIs('settings.*')">Pengaturan</flux:navbar.item>
                @endrole
            </flux:navbar>
        </flux:header>

        <flux:main>
            @if (session('status'))
                <div class="mx-auto max-w-6xl my-4 px-4">
                    <div class="px-4 py-3 rounded-md bg-green-50 text-green-800 dark:bg-green-900/30 dark:text-green-200">
                        {{ session('status') }}
                    </div>
                </div>
            @endif
            @if (isset($header))
                <div class="mb-4">
                    {{ $header }}
                </div>
            @endif
            @if(isset($schoolContext))
                <div class="mb-4 text-sm text-zinc-500">
                    Mode: {{ $schoolContext['level_name'] }} — Terminologi: {{ $schoolContext['terminology']['student'] }}/{{ $schoolContext['terminology']['teacher'] }}
                </div>
            @endif
            {{ $slot }}
        </flux:main>
        <flux:toast />
        <livewire:layout.navigation class="hidden" />
        @livewireScripts
        @fluxScripts
    </body>
</html>
