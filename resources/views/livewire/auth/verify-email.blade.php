<div>
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <h1 class="text-2xl font-bold text-gray-800 text-center mb-4">Verifikasi Email Anda</h1>
        <p class="text-gray-600 text-center mb-6">
            Sebelum melanjutkan, silakan cek email Anda dan klik link verifikasi yang kami kirim.
        </p>

        @if (session('message'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-center">
                {{ session('message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition duration-200">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <div class="mt-4 text-center">
            {{-- <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               class="text-red-500 hover:underline">
               Logout
            </a> --}}
            {{-- <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form> --}}
        </div>
    </div>
</div>
