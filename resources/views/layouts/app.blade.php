<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Panel</title>
    <link rel="icon" type="img/logo.jpg" href="{{ asset('img/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- CSS Bootstrap (Biarkan agar halaman lain tidak berantakan) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Ini adalah Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Hapus link FullCalendar dari sini -->

    <!-- Tambahkan "slot" untuk CSS halaman spesifik -->
    @stack('styles')
</head>
    <style>
        .sidebar {
            background-color: #343a40;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            color: #adb5bd;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        .sidebar-link:hover {
            background-color: #495057;
            color: #fff;
        }
        .sidebar-link.active {
            background-color: #f3b61f;
            color: #343a40;
            border-left: 4px solid #fff;
        }
        .sidebar-link i {
            width: 2rem; /* Memberi ruang tetap untuk ikon */
            font-size: 1rem;
        }
    </style>
    <body class="font-sans antialiased" x-data="{ open: false }">
  <div class="min-h-screen bg-gray-100 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-dark hidden sm:flex flex-col">
      @include('layouts.navigation')
    </aside>

    <!-- Sidebar Mobile -->
<aside x-show="open" @click.away="open = false" 
    class="fixed inset-y-0 left-0 w-64 bg-black text-white z-50 p-4 sm:hidden transition-transform transform" 
    x-transition>
    @include('layouts.navigation')
</aside>


    <!-- Content -->
    <div class="flex-1 flex flex-col">
      <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
          @if (isset($header))
            <div class="font-semibold text-xl text-gray-800 leading-tight">
              {{ $header }}
            </div>
          @endif

          <!-- User Dropdown -->
          <div class="hidden sm:flex sm:items-center sm:ms-6">
            <x-dropdown align="right" width="48">
              <x-slot name="trigger">
                <button class="inline-flex items-center px-3 py-2 border text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">
                  <div>{{ Auth::user()->name }}</div>
                  <div class="ms-1"><i class="fa-solid fa-chevron-down"></i></div>
                </button>
              </x-slot>
              <x-slot name="content">
                <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                  </x-dropdown-link>
                </form>
              </x-slot>
            </x-dropdown>
          </div>

          <!-- Hamburger Mobile -->
          <button @click="open = !open" class="sm:hidden text-gray-700">
            <i class="fa-solid fa-bars text-2xl"></i>
          </button>
        </div>
      </header>

      <main class="flex-1 p-6">
        @include('sweetalert::alert')
        {{ $slot }}
      </main>
    </div>
  </div>

    <script src="//unpkg.com/alpinejs" defer></script>
        
        <!-- HAPUS SCRIPT BOOTSTRAP INI - INI PENYEBAB ERROR -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Hapus juga script FullCalendar dari sini -->
        
        <!-- Tambahkan "slot" untuk SCRIPT halaman spesifik -->
        @stack('scripts')
</body>
</html>