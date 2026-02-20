<x-guest-layout>
    <h1 class="gg-h2 mb-6 text-center">Create your account</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label class="gg-muted text-xs">Name</label>
            <input type="text" name="name" required class="gg-input mt-1">
        </div>

        <div>
            <label class="gg-muted text-xs">Email</label>
            <input type="email" name="email" required class="gg-input mt-1">
        </div>

        <div>
            <label class="gg-muted text-xs">Password</label>
            <input type="password" name="password" required class="gg-input mt-1">
        </div>

        <div>
            <label class="gg-muted text-xs">Confirm Password</label>
            <input type="password" name="password_confirmation" required class="gg-input mt-1">
        </div>

        <button type="submit" class="gg-btn-primary w-full">Register</button>
    </form>

    <div class="my-5 text-center text-xs text-slate-500">or continue with</div>

    <a href="{{ route('auth.google.redirect') }}" class="gg-btn w-full justify-center">
        Continue with Google
    </a>

    <p class="mt-6 text-center text-xs text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="gg-link">Sign in</a>
    </p>
</x-guest-layout>
