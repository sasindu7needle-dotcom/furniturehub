<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | Furniture Hub</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-dark font-sans text-white antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-8 sm:px-8">
        <img src="{{ asset('images/home/hero.webp') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center" aria-hidden="true">
        <div class="absolute inset-0 bg-[linear-gradient(105deg,rgba(18,18,18,0.96)_0%,rgba(18,18,18,0.88)_48%,rgba(18,18,18,0.5)_100%)]"></div>
        <div class="absolute -left-32 top-1/3 h-80 w-80 rounded-full bg-brand-orange/20 blur-3xl"></div>

        <section class="relative z-10 grid w-full max-w-[1180px] overflow-hidden rounded-lg border border-white/10 bg-brand-dark/85 shadow-2xl backdrop-blur-md lg:grid-cols-[1fr_1.05fr]">
            <div class="hidden min-h-[680px] flex-col justify-between border-r border-white/10 p-12 lg:flex xl:p-16">
                <a href="{{ route('home') }}" class="flex flex-col leading-none" aria-label="Furniture Hub home">
                    <span class="text-2xl font-bold tracking-[0.15em]">FURNITURE</span>
                    <span class="mt-1 text-sm font-semibold tracking-[0.34em] text-gray-400">HUB.</span>
                </a>

                <div>
                    <p class="mb-6 flex items-center gap-4 text-[11px] font-medium uppercase tracking-[0.14em] text-gray-400 before:block before:h-px before:w-10 before:bg-brand-orange">Admin Portal</p>
                    <h1 class="max-w-md text-5xl font-medium leading-[1.08] tracking-[-0.04em]">Manage considered<br><span class="text-gray-500">furniture experiences.</span></h1>
                    <p class="mt-7 max-w-md text-sm leading-7 text-gray-400">A secure workspace for managing the Furniture Hub catalogue and store configuration.</p>
                </div>

                <p class="text-[10px] uppercase tracking-[0.16em] text-gray-600">Furniture Hub Administration</p>
            </div>

            <div class="flex min-h-[620px] items-center bg-white px-6 py-14 text-brand-dark sm:px-12 lg:min-h-[680px] lg:px-16 xl:px-20">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-14 flex flex-col leading-none lg:hidden" aria-label="Furniture Hub home">
                        <span class="text-xl font-bold tracking-[0.15em]">FURNITURE</span>
                        <span class="mt-1 text-xs font-semibold tracking-[0.34em] text-gray-400">HUB.</span>
                    </a>

                    <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.14em] text-brand-orange">Welcome back</p>
                    <h2 class="text-3xl font-medium tracking-[-0.035em] sm:text-4xl">Sign in to your account</h2>
                    <p class="mb-10 mt-4 text-sm leading-6 text-gray-500">Enter your administrator credentials to continue.</p>

                    @if ($errors->any())
                        <div class="mb-7 border-l-2 border-red-500 bg-red-50 px-4 py-3 text-xs leading-5 text-red-700" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login.store') }}" method="post" class="space-y-7">
                        @csrf
                        <div>
                            <label for="username" class="mb-3 block text-[11px] font-semibold uppercase tracking-[0.1em] text-gray-600">Username</label>
                            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username" class="h-14 w-full border border-gray-300 bg-white px-4 text-sm outline-none transition placeholder:text-gray-400 focus:border-brand-orange focus:ring-1 focus:ring-brand-orange" placeholder="Enter username">
                        </div>

                        <div>
                            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                <label for="password" class="text-[11px] font-semibold uppercase tracking-[0.1em] text-gray-600">Password</label>
                                <button type="button" class="text-[11px] font-medium text-gray-500 transition hover:text-brand-orange" data-password-toggle aria-controls="password">Show password</button>
                            </div>
                            <input id="password" name="password" type="password" required autocomplete="current-password" class="h-14 w-full border border-gray-300 bg-white px-4 text-sm outline-none transition placeholder:text-gray-400 focus:border-brand-orange focus:ring-1 focus:ring-brand-orange" placeholder="Enter password">
                        </div>

                        <button type="submit" class="flex h-14 w-full items-center justify-center gap-3 bg-brand-orange text-[11px] font-semibold uppercase tracking-[0.12em] text-white transition hover:bg-brand-orange-hover focus:outline-none focus:ring-2 focus:ring-brand-orange focus:ring-offset-2">
                            Sign in
                            <span aria-hidden="true">→</span>
                        </button>
                    </form>

                    <div class="mt-10 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-6 text-[11px] text-gray-400">
                        <span>Secure administrator access</span>
                        <a href="{{ route('home') }}" class="font-medium text-gray-600 transition hover:text-brand-orange">← Back to website</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
