<x-guest-layout>
    <h1 class="text-3xl font-semibold">Welcome back</h1>
    <p class="mt-2 text-muted">Sign in to manage your stock.</p>

    @if (session('status'))
        <p class="mt-6 rounded-lg border border-info/40 bg-info/10 px-4 py-3 text-sm text-fg" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5" novalidate>
        @csrf
        <x-field name="email" type="email" label="Email" autocomplete="username" autofocus required />
        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="f-password" class="label mb-0">Password</label>
                <a href="{{ route('password.request') }}" class="text-sm font-medium text-accent hover:text-accent-hover">Forgot password?</a>
            </div>
            <input id="f-password" name="password" type="password" required autocomplete="current-password" class="input">
        </div>
        <label class="flex items-center gap-2.5 text-sm text-muted">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line-strong bg-well text-accent focus:ring-accent/40 focus:ring-offset-white">
            Keep me signed in
        </label>
        <button class="btn-primary w-full">Sign in <x-icon name="arrow-right" class="h-4 w-4" /></button>
    </form>

    <p class="mt-8 text-sm text-muted">Accounts are created by an administrator.</p>
</x-guest-layout>
