<x-guest-layout>
    <h1 class="text-3xl font-semibold">Verify your email</h1>
    <p class="mt-2 text-muted">We sent a verification link to your email address. Didn't get it? We can send another.</p>
    @if (session('status') == 'verification-link-sent')
        <p class="mt-6 rounded-lg border border-success/40 bg-success/10 px-4 py-3 text-sm text-cream" role="status">A new verification link has been sent.</p>
    @endif
    <div class="mt-8 flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn-primary">Resend email</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-ghost">Sign out</button></form>
    </div>
</x-guest-layout>
