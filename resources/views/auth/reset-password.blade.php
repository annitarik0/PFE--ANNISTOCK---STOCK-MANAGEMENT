<x-guest-layout>
    <h1 class="text-3xl font-semibold">Choose a new password</h1>
    <p class="mt-2 text-muted">At least 10 characters, with upper and lower case, a number and a symbol.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-field name="email" type="email" label="Email" :value="$request->email" autocomplete="username" required />
        <x-field name="password" type="password" label="New password" autocomplete="new-password" required />
        <x-field name="password_confirmation" type="password" label="Confirm password" autocomplete="new-password" required />
        <button class="btn-primary w-full">Reset password</button>
    </form>
</x-guest-layout>
