<x-guest-layout>
    <h1 class="gg-h2 mb-6 text-center">Sign in to your account</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="gg-muted text-xs">Email</label>
            <input type="email" name="email" required autofocus class="gg-input mt-1">
        </div>

        <div>
            <label class="gg-muted text-xs">Password</label>
            <input type="password" name="password" required class="gg-input mt-1">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded bg-slate-800 border-white/10">
                Remember me
            </label>

            <a href="{{ route('password.request') }}" class="gg-link">Forgot password?</a>
        </div>

        <button type="submit" class="gg-btn-primary w-full">Login</button>
    </form>

    <div class="my-5 text-center text-xs text-slate-500">or continue with</div>

    <a href="{{ route('auth.google.redirect') }}" class="gg-btn w-full justify-center">
        Continue with Google
    </a>

    <p class="mt-6 text-center text-xs text-slate-400">
        New here?
        <a href="{{ route('register') }}" class="gg-link">Create an account</a>
    </p>
</x-guest-layout>
