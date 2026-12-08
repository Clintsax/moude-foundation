<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-ink min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-brand/20 blur-3xl"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-gold/10 blur-3xl"></div>

    <div class="relative w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-2xl p-4 shadow-lift">
                <img src="{{ asset('images/logo.png') }}" alt="Michael Onuigweudeh Foundation" class="h-12 w-auto">
            </div>
            <h1 class="mt-6 text-2xl font-extrabold text-white">Admin Panel</h1>
            <p class="mt-1 text-white/60 text-sm">Sign in to manage the foundation website</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="bg-white rounded-3xl shadow-lift p-8">
            @csrf

            @if($errors->any())
                <div class="mb-5 bg-brand-soft border border-brand/20 rounded-xl p-4">
                    <p class="text-sm text-brand font-medium">{{ $errors->first() }}</p>
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="admin@moudefoundation.org">
            </div>

            <div class="mt-5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Password</label>
                <input type="password" id="password" name="password" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="••••••••••••">
            </div>

            <label class="mt-4 flex items-center gap-2 text-sm text-ink-soft cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-brand focus:ring-brand">
                Remember me
            </label>

            <button type="submit" class="btn-sweep mt-6 w-full inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all shadow-lift">
                Sign In
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </button>
        </form>

        <p class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-white/50 hover:text-white text-sm transition-colors">← Back to website</a>
        </p>
    </div>

</body>
</html>
