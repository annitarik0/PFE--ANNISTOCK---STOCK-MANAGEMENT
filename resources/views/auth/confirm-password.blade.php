<x-guest-layout>
    <h1 class="text-3xl font-semibold">Confirm your password</h1>
    <p class="mt-2 text-muted">This is a secure area. Please confirm your password to continue.</p>
    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <x-field name="password" type="password" label="Password" autocomplete="current-password" required />
        <button class="btn-primary w-full">Confirm</button>
    </form>
</x-guest-layout>
