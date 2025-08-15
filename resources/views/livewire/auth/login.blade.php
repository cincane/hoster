<div>
    <div class="max-w-md mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Login</h2>

    @if(session('error'))
        <div class="mb-3 text-sm text-red-600">{{ session('error') }}</div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="mb-3">
        <label class="block text-sm">Username</label>
        <input wire:model.defer="username" class="w-full border p-2 rounded" />
        </div>

        <div class="mb-3">
        <label class="block text-sm">Password</label>
        <input wire:model.defer="password" type="password" class="w-full border p-2 rounded" />
        </div>

        <button class="px-4 py-2 bg-blue-600 rounded">Login</button>
        <a href="{{ route('register') }}" class="ml-3 text-sm text-blue-600">Register</a>
    </form>
    </div>
</div>
