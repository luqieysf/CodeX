<x-layout title="My account">
    <h1>My account</h1>
    <div class="grid items-start gap-5 lg:grid-cols-2">
        <form method="POST" action="{{ route('account') }}" class="panel grid gap-4">@csrf @method('PUT')
            <h2>About me</h2>
            <p class="text-muted">Username: <strong class="text-ink">{{ auth()->user()->handle }}</strong></p>
            <x-field label="Your name" name="name" :value="auth()->user()->name" maxlength="80" required />
            <x-field label="What you do best" name="specialty" type="select">
                @foreach (config('codex.specialties') as $specialty)<option value="{{ $specialty }}" @selected(old('specialty', auth()->user()->specialty) === $specialty)>{{ ucfirst($specialty) }}</option>@endforeach
            </x-field>
            <button class="btn btn-main justify-self-start">Save</button>
        </form>
        <form method="POST" action="{{ route('password') }}" class="panel accent-magenta grid gap-4">@csrf @method('PUT')
            <h2>Change password</h2>
            <x-field label="Current password" name="current_password" type="password" autocomplete="current-password" required />
            <x-field label="New password" name="password" type="password" autocomplete="new-password" minlength="8" required />
            <x-field label="New password again" name="password_confirmation" type="password" autocomplete="new-password" required />
            <button class="btn justify-self-start">Change password</button>
        </form>
    </div>
</x-layout>
