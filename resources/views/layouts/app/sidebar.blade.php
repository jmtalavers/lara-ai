<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="sparkles" :href="route('chat')" :current="request()->routeIs('chat')" wire:navigate>
                        {{ __('Chat') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @auth
            @if (! request()->routeIs('chat'))
                <div
                    x-data="{ open: false }"
                    x-on:chatbot-close.window="open = false"
                    class="fixed z-50"
                >
                    <!-- Backdrop (mobile) -->
                    <div
                        x-show="open"
                        x-transition.opacity
                        class="sm:hidden fixed inset-0 bg-black/40"
                        x-on:click="open = false"
                        aria-hidden="true"
                    ></div>

                    <!-- Panel -->
                    <div
                        x-show="open"
                        x-transition
                        class="fixed bottom-0 left-0 right-0 sm:left-auto sm:right-6 sm:bottom-24
                               w-full sm:w-[420px] h-[75vh] sm:h-[620px]
                               bg-zinc-950 border border-zinc-800 shadow-2xl
                               rounded-t-2xl sm:rounded-2xl overflow-hidden"
                        role="dialog"
                        aria-label="Chatbot"
                    >
                        <livewire:chatbot :embedded="true" />
                    </div>

                    <!-- Launcher -->
                    <button
                        type="button"
                        x-on:click="open = !open"
                        class="fixed bottom-6 right-6 w-14 h-14 rounded-full
                               bg-zinc-900 border border-zinc-800 shadow-xl
                               text-zinc-100 hover:bg-zinc-800 transition-colors
                               flex items-center justify-center"
                        aria-label="Open chat"
                    >
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m9-2a9 9 0 11-16.32-5.906A9 9 0 0121 12c0 2.125-.737 4.078-1.97 5.62L21 21l-4.255-1.418A8.96 8.96 0 0112 21" />
                        </svg>
                    </button>
                </div>
            @endif
        @endauth

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
