<x-layout title="Create an account">
    <form method="POST" action="{{ route('register') }}" class="panel mx-auto grid w-full max-w-lg gap-4 lg:mt-8">@csrf
        <h1 class="text-2xl">Create an account</h1>
        <x-field label="Your name" name="name" autocomplete="name" maxlength="80" required />
        <x-field label="Username" name="handle" autocomplete="username" maxlength="24" hint="Letters, numbers, dots and dashes." required />
        <x-field label="What you do best" name="specialty" type="select" required>
            @foreach (config('codex.specialties') as $specialty)<option value="{{ $specialty }}" @selected(old('specialty') === $specialty)>{{ ucfirst($specialty) }}</option>@endforeach
        </x-field>
        <x-field label="Password" name="password" type="password" autocomplete="new-password" minlength="8" hint="At least 8 characters." required />
        <x-field label="Password again" name="password_confirmation" type="password" autocomplete="new-password" required />
        <button class="btn btn-main">Create account</button>
        <p class="text-center text-muted">Already have one? <a class="text-cyan underline" href="{{ route('login') }}">Log in</a></p>
    </form>
</x-layout>
