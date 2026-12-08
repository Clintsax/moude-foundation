@extends('layouts.admin')

@section('title', 'Profile')

@section('content')

<div class="max-w-xl">
    <div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8">
        <div class="flex items-center gap-4 mb-7">
            <div class="w-16 h-16 rounded-full bg-brand text-white flex items-center justify-center font-extrabold text-2xl">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <h2 class="text-xl font-extrabold text-ink">{{ $user->name }}</h2>
                <p class="text-sm text-ink-soft">Administrator account</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 bg-brand-soft border border-brand/20 rounded-2xl p-4">
                <ul class="text-sm text-brand font-medium space-y-1">
                    @foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            </div>

            <div class="border-t border-cream-dark pt-5">
                <h3 class="font-extrabold text-ink text-sm mb-1">Change Password</h3>
                <p class="text-xs text-ink-soft mb-4">Leave all three blank to keep your current password.</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">New Password</label>
                            <input type="password" name="password" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Confirm New</label>
                            <input type="password" name="password_confirmation" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">Save Profile</button>
        </form>
    </div>
</div>

@endsection
