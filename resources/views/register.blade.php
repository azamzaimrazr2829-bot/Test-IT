<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account &mdash; {{ config('app.name', 'MyApp') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 flex items-center justify-center p-6">

    <div class="w-full max-w-md">

        {{-- Card --}}
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-xl">

            {{-- Brand --}}
            <div class="flex items-center gap-2.5 mb-8">
                <div class="w-8 h-8 bg-lime-400 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-zinc-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span class="font-semibold text-zinc-100 tracking-tight">Test IT</span>
            </div>

            {{-- Heading --}}
            <h1 class="text-2xl font-bold text-zinc-100 mb-1">Create an account</h1>
            <p class="text-sm text-zinc-500 mb-6">Fill in the details below to get started.</p>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl px-4 py-3 mb-5">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-xs font-medium text-zinc-400 uppercase tracking-widest mb-1.5">
                        Full Name
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="John Doe"
                            class="w-full bg-zinc-950 border @error('name') border-red-500 @else border-zinc-800 @enderror rounded-xl text-zinc-100 text-sm pl-10 pr-4 py-3 outline-none focus:border-lime-400 focus:ring-2 focus:ring-lime-400/10 transition placeholder:text-zinc-600"
                        >
                    </div>
                    @error('name')
                        <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-medium text-zinc-400 uppercase tracking-widest mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="M22 7l-10 7L2 7"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="you@email.com"
                            class="w-full bg-zinc-950 border @error('email') border-red-500 @else border-zinc-800 @enderror rounded-xl text-zinc-100 text-sm pl-10 pr-4 py-3 outline-none focus:border-lime-400 focus:ring-2 focus:ring-lime-400/10 transition placeholder:text-zinc-600"
                        >
                    </div>
                    @error('email')
                        <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-medium text-zinc-400 uppercase tracking-widest mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Min. 8 characters"
                            class="w-full bg-zinc-950 border @error('password') border-red-500 @else border-zinc-800 @enderror rounded-xl text-zinc-100 text-sm pl-10 pr-10 py-3 outline-none focus:border-lime-400 focus:ring-2 focus:ring-lime-400/10 transition placeholder:text-zinc-600"
                        >
                        <button type="button" onclick="togglePassword('password', 'eye-pw')"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-300 transition focus:outline-none">
                            <svg id="eye-pw" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-zinc-400 uppercase tracking-widest mb-1.5">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 pointer-events-none">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Repeat your password"
                            class="w-full bg-zinc-950 border @error('password_confirmation') border-red-500 @else border-zinc-800 @enderror rounded-xl text-zinc-100 text-sm pl-10 pr-10 py-3 outline-none focus:border-lime-400 focus:ring-2 focus:ring-lime-400/10 transition placeholder:text-zinc-600"
                        >
                        <button type="button" onclick="togglePassword('password_confirmation', 'eye-pw-confirm')"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-300 transition focus:outline-none">
                            <svg id="eye-pw-confirm" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full bg-lime-400 hover:bg-lime-300 active:scale-[.98] text-zinc-950 font-semibold text-sm rounded-xl py-3 mt-2 transition-all duration-150"
                >
                    Create Account
                </button>

            </form>

            {{-- Login Link --}}
            @if (Route::has('login'))
                <div class="border-t border-zinc-800 mt-6 pt-5 text-center text-sm text-zinc-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-lime-400 font-medium hover:underline ml-1">
                        Sign in
                    </a>
                </div>
            @endif

        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-zinc-600 mt-6">
            &copy; {{ date('Y') }} {{ config('app.name', 'MyApp') }}. All rights reserved.
        </p>

    </div>

    <script>
        const eyeOpen = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
        const eyeOff  = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon  = document.getElementById(iconId);
            const show  = input.type === 'password';
            input.type  = show ? 'text' : 'password';
            icon.innerHTML = show ? eyeOff : eyeOpen;
        }
    </script>

</body>
</html>