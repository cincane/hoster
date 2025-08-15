<div class="max-w-xl mx-auto p-6 bg-white rounded shadow">
    <div class="text-center mb-6">
        <h1 class="text-3xl font-bold text-red-600">CODEHOSTER</h1>
        <h2 class="text-xl text-gray-700 mt-2">Register</h2>
    </div>

    <form wire:submit.prevent="register">
        <div class="mb-3">
            <label class="block text-sm">Name</label>
            <input wire:model.defer="name" type="text" class="w-full border p-2 rounded" />
            @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-sm">Username</label>
            <input wire:model.defer="username" class="w-full border p-2 rounded" />
            @error('username') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-sm">City</label>
            <input wire:model.defer="city" class="w-full border p-2 rounded" />
        </div>

        <div class="mb-3">
            <label class="block text-sm">Phone</label>
            <input wire:model.defer="phone" class="w-full border p-2 rounded" />
        </div>

        <div class="mb-3">
            <label class="block text-sm">Email</label>
            <input wire:model.defer="email" type="email" class="w-full border p-2 rounded" />
            @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-sm">Password</label>
            <input wire:model.defer="password" type="password" class="w-full border p-2 rounded" />
            @error('password') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm">Confirm Password</label>
            <input wire:model.defer="password_confirmation" type="password" class="w-full border p-2 rounded" />
        </div>

        <button type="submit" class="w-full px-4 py-2 text-blue-600 rounded hover:text-blue-900 mb-4">
            Register
        </button>
    </form>

    <div class="text-center">
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800">Already have an account? Login</a>
    </div>
</div>