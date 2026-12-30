<x-layout title="Log in">
    <div class="mx-auto grid w-full max-w-5xl items-center gap-10 py-6 lg:grid-cols-2 lg:py-16">
        <section>
            <h1 class="text-4xl leading-tight sm:text-5xl">Your team’s work, live in one place</h1>
            <p class="mt-4 max-w-md text-xl text-muted">Plan missions, vote on ideas, share files and play a game together. When someone changes something, everyone sees it straight away.</p>
            @if ($demo->isNotEmpty())
                <div class="panel accent-green mt-8">
                    <h2>Try it without an account</h2>
                    <p class="mb-4 text-muted">This is a made-up team. Open both in two browsers to see the live updates.</p>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($demo as $person)
                            <form method="POST" action="{{ route('demo', $person->handle) }}">@csrf
                                <button class="btn w-full">{{ $person->leads() ? 'Enter as the leader' : 'Enter as a member' }}</button></form>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
        <form method="POST" action="{{ route('login') }}" class="panel grid gap-4">@csrf
            <h2 class="text-xl">Log in</h2>
            <x-field label="Username" name="handle" autocomplete="username" required autofocus />
            <x-field label="Password" name="password" type="password" autocomplete="current-password" required />
            <label class="flex items-center gap-2"><input type="checkbox" class="check" name="remember" value="1"> Keep me logged in</label>
            <button class="btn btn-main">Log in</button>
            <p class="text-center text-muted">New here? <a class="text-cyan underline" href="{{ route('register') }}">Create an account</a></p>
        </form>
    </div>
</x-layout>
