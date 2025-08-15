<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Xcode Hoster</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-gray-100">
  <div class="min-h-screen flex">

    <!-- Sidebar -->
    {{-- <aside class="w-64 bg-white border-r hidden md:block">
      <div class="p-4">
        <img src="{{ asset('img/xcodehoster21x.png') }}" class="h-8 mb-4" alt="logo">
        <nav class="space-y-2">
          <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 text-sm text-gray-700 hover:bg-gray-50">
            <span class="ml-2">Overview</span>
          </a>
          <a href="{{ route('admin.users') }}" class="flex items-center p-2 text-sm text-gray-700 hover:bg-gray-50">
            <span class="ml-2">List User</span>
          </a>
          <a href="{{ route('product') }}" class="flex items-center p-2 text-sm text-gray-700 hover:bg-gray-50">
            <span class="ml-2">Product</span>
          </a>
        </nav>
      </div>
    </aside> --}}

    @livewire('navbar')
    @livewire('sidebar')

    <div class="p-4 md:ml-64 h-auto pt-20">
      <!-- Top bar -->
      {{-- <div class="flex justify-between items-center mb-4">
        <div></div>
        <div>
          @auth
            <span class="text-sm mr-3">{{ auth()->user()->name }}</span>
            <a href="#" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               class="text-sm text-red-600">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
              @csrf
            </form>
          @endauth
        </div>
      </div> --}}

      <!-- Page content slot -->
      {{ $slot }}
    </div>
  </div>

  @livewireScripts
  <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
