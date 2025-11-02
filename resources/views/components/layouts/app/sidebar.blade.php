<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800 flex">

    {{-- === SIDEBAR UTAMA === --}}
    <flux:sidebar 
        sticky 
        stashable 
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 w-64 flex-shrink-0">

        {{-- Tombol Tutup (Mobile) --}}
        <flux:sidebar.toggle class="lg:hidden" icon="menu" />

        {{-- Logo & Judul --}}
        <a href="{{ route('dashboard') }}" 
           class="me-5 flex items-center space-x-2 rtl:space-x-reverse mt-4" 
           wire:navigate>

            <span class="font-semibold text-blue-600 dark:text-blue-400">
                RS Sehat
            </span>
        </a>

        {{-- === MENU UTAMA === --}}
        <flux:navlist variant="outline" class="mt-6">
            <flux:navlist.group :heading="__('Menu Utama')" class="grid gap-1">

                <flux:navlist.item icon="home" 
                    :href="route('dashboard')" 
                    :current="request()->routeIs('dashboard')" 
                    wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navlist.item>


                <flux:navlist.item icon="user" 
                    :href="route('petugas.loket')" 
                    :current="request()->routeIs('petugas.loket')" 
                    wire:navigate>
                    {{ __('Petugas Loket') }}
                </flux:navlist.item>

                
            <flux:navlist.item icon="monitor" 
                    :href="route('display.antrian')" 
                    :current="request()->routeIs('display.antrian')" 
                    wire:navigate>
                    {{ __('Display Antrian') }}
                </flux:navlist.item>


            </flux:navlist.group>
        </flux:navlist>

        <flux:spacer />

        {{-- === LINK EKSTERNAL === --}}
        <flux:navlist variant="outline" class="mb-4">
            <flux:navlist.item icon="github" 
                href="https://github.com/laravel/livewire-starter-kit" 
                target="_blank">
                {{ __('Repository') }}
            </flux:navlist.item>

            <flux:navlist.item icon="book" 
                href="https://laravel.com/docs/starter-kits#livewire" 
                target="_blank">
                {{ __('Documentation') }}
            </flux:navlist.item>
        </flux:navlist>

        {{-- === PROFILE (DESKTOP) === --}}
        @auth
        <flux:dropdown class="hidden lg:block mb-4" position="bottom" align="start">
            <flux:profile
                :name="auth()->user()->name"
                :initials="auth()->user()->initials()"
                icon:trailing="chevrons-up-down"
            />

            <flux:menu class="w-[220px]">
                <flux:menu.item 
                    :href="route('profile.edit')" 
                    icon="settings" 
                    wire:navigate>
                    {{ __('Settings') }}
                </flux:menu.item>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item 
                        as="button" 
                        type="submit" 
                        icon="log-out" 
                        class="w-full">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
        @endauth
    </flux:sidebar>

    {{-- === AREA KONTEN DI KANAN SIDEBAR === --}}
    <div class="flex-1 flex flex-col">

        {{-- === HEADER MOBILE === --}}
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="menu" inset="left" />
            <flux:spacer />
            @auth
            <flux:dropdown position="top" align="end">
                <flux:profile 
                    :initials="auth()->user()->initials()" 
                    icon-trailing="chevron-down" 
                />
                <flux:menu>
                    <flux:menu.item 
                        :href="route('profile.edit')" 
                        icon="settings" 
                        wire:navigate>
                        {{ __('Settings') }}
                    </flux:menu.item>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item 
                            as="button" 
                            type="submit" 
                            icon="log-out" 
                            class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
            @endauth
        </flux:header>

        {{-- === KONTEN UTAMA === --}}
        <main class="p-6 w-full overflow-y-auto">
            {{ $slot }}
        </main>
    </div>

    @fluxScripts
</body>
</html>
