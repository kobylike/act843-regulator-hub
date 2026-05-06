<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-gray-100">
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md border border-slate-100">
        <div class="text-center mb-8">
            <div class="text-4xl mb-3">📝</div>
            <h1 class="text-2xl font-bold text-slate-800">Regulator Account</h1>
            <p class="text-slate-500 text-sm mt-1">Create an account to access compliance data</p>
        </div>

        <form wire:submit="register">
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Full name</label>
                <input type="text" wire:model="name"
                    class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition"
                    placeholder="John Doe">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Email address</label>
                <input type="email" wire:model="email"
                    class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition"
                    placeholder="you@example.com">
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                <input type="password" wire:model="password"
                    class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition"
                    placeholder="••••••••">
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Confirm password</label>
                <input type="password" wire:model="password_confirmation"
                    class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition"
                    placeholder="••••••••">
            </div>

            <button type="submit" wire:loading.attr="disabled"
                class="w-full bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-medium py-2.5 rounded-xl transition duration-200 shadow-sm cursor-pointer disabled:opacity-50">

                <span wire:loading.remove>Register</span>
                <span wire:loading>Registering...</span>
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-500">
            Already have an account?
            <a wire:navigate href="{{ route('login') }}" class="text-indigo-600 hover:underline">Sign in</a>
        </div>
    </div>
</div>