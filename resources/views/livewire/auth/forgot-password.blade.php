<div class="space-y-6">
    <div class="text-center">
        <h1 class="text-2xl font-bold font-heading text-navy">Forgot Password</h1>
        <p class="text-gray-500 mt-2 text-sm">Enter your email address and we will send you a password reset link.</p>
    </div>

    @if ($message)
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl">
            <div class="flex">
                <div class="ml-3">
                    <p class="text-sm text-amber-700">
                        {{ $message }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <form wire:submit="sendResetLink" class="space-y-4">
        <div>
            <x-input wire:model="email" id="email" type="email" label="Email Address" required autofocus />
        </div>

        <x-button type="submit" class="w-full">
            Email Password Reset Link
        </x-button>

        <div class="text-center mt-4">
            <a href="{{ route('login') ?? '#' }}" class="text-sm text-primary hover:underline">Back to login</a>
        </div>
    </form>
</div>
