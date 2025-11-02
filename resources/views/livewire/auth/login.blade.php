<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header 
            :title="__('Log in to your account')" 
            :description="__('Enter your email and password below to log in')" 
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email address')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    :label="__('Password')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Password')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-sm end-0" :href="route('password.request')" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

            <!-- Tombol Login -->
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">
                    {{ __('Log in') }}
                </flux:button>
            </div>
        </form>

        <!-- Divider -->
        <div class="flex items-center my-2">
            <div class="flex-grow border-t border-zinc-300 dark:border-zinc-700"></div>
            <span class="px-3 text-sm text-zinc-500 dark:text-zinc-400">or</span>
            <div class="flex-grow border-t border-zinc-300 dark:border-zinc-700"></div>
        </div>

        <!-- Login with Google -->
        <div class="flex justify-center">
            <a 
                href="{{ route('google.login') }}" 
                class="w-full flex items-center justify-center gap-3 border border-zinc-300 dark:border-zinc-700 rounded-md py-2 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors duration-200"
            >
                <img 
                    src="https://www.svgrepo.com/show/475656/google-color.svg" 
                    alt="Google" 
                    class="w-5 h-5"
                >
                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                    Login with Google
                </span>
            </a>
        </div>

        <!-- Link ke Register -->
        @if (Route::has('register'))
            <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
                <span>{{ __('Don\'t have an account?') }}</span>
                <flux:link :href="route('register')" wire:navigate>
                    {{ __('Sign up') }}
                </flux:link>
            </div>
        @endif
    </div>
</x-layouts.auth>
