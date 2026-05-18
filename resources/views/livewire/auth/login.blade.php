<div>
    <div class="mb-8 text-center sm:text-left">
        <h1 class="text-3xl font-bold font-heading text-navy tracking-tight mb-2">Welcome back</h1>
        <p class="text-gray-500 text-sm">Please enter your credentials to access your account.</p>
    </div>

    @if (session('error'))
        <div class="mb-6 flex items-start gap-3 p-4 bg-red-50 border border-red-100 rounded-xl text-sm text-red-700 shadow-sm">
            <svg class="w-5 h-5 shrink-0 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="leading-relaxed">{{ session('error') }}</p>
        </div>
    @endif

    <form wire:submit="login" class="space-y-5">
        {{-- Email --}}
        <div class="space-y-2">
            <label for="email" class="block text-sm font-semibold text-gray-700">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </div>
                <input
                    wire:model="email"
                    id="email"
                    type="email"
                    autocomplete="email"
                    autofocus
                    required
                    placeholder="student@atc.ac.tz"
                    class="w-full rounded-xl border border-gray-200 pl-11 pr-4 py-3 text-sm text-navy placeholder-gray-400 bg-gray-50 focus:bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-200"
                >
            </div>
            @error('email')<p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>@enderror
        </div>

        {{-- Password --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <a href="{{ route('password.request') }}" class="text-sm text-primary hover:text-primary-dark hover:underline font-medium transition-colors">Forgot password?</a>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input
                    wire:model="password"
                    id="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded-xl border border-gray-200 pl-11 pr-4 py-3 text-sm text-navy placeholder-gray-400 bg-gray-50 focus:bg-white focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 transition-all duration-200"
                >
            </div>
            @error('password')<p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>@enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center gap-3 pt-2">
            <div class="relative flex items-start">
                <div class="flex items-center h-5">
                    <input
                        wire:model="remember"
                        id="remember_me"
                        type="checkbox"
                        class="w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary/50 transition-colors"
                    >
                </div>
                <div class="ml-2 text-sm">
                    <label for="remember_me" class="font-medium text-gray-600 select-none cursor-pointer">Keep me signed in</label>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="pt-2">
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-primary/30 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-primary/30 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2 group transform active:scale-[0.98]"
            >
                <svg wire:loading class="animate-spin w-5 h-5 text-white/80" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span wire:loading.remove>Sign In to Portal</span>
                <span wire:loading>Authenticating...</span>
                <svg wire:loading.remove class="w-4 h-4 text-white/80 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>
    </form>

    {{-- Role hint --}}
    <div class="mt-8 pt-6 border-t border-gray-100">
        <div class="flex items-start gap-3 p-4 bg-blue-50/50 rounded-xl">
            <div class="p-1.5 bg-blue-100 rounded-lg text-primary shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-semibold text-navy mb-1">Role-Based Access</h4>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Your dashboard (Admin, Lecturer, or Student) will automatically launch based on your assigned credentials.
                </p>
            </div>
        </div>
    </div>
</div>
