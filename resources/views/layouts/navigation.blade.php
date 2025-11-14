<nav x-data="{ open: false }" class="flex-1 flex flex-col justify-between bg-gray-900">
    <div>
        <!-- Logo & Brand -->
        <div class="flex items-center justify-center h-20 border-b border-gray-700">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                {{-- <img src="{{ asset('img/logo.jpg') }}" alt="Logo DKM" class="w-12 h-12 rounded-full border-2 border-yellow-400"> --}}
                <span class="text-white font-bold text-lg">DKM Admin</span>
            </a>
        </div>

        <!-- Menu -->
        <div class="mt-5 space-y-2">
            <a href="{{ route('dashboard') }}" 
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <h6 class="px-5 pt-4 pb-2 text-xs font-bold text-gray-400 uppercase">Manajemen Konten</h6>
            
            <a href="{{route('data_ustadz')}}" class="sidebar-link {{ request()->routeIs('data_ustadz') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Manajemen Ustadz</span>
            </a>
            <a href="{{route('data_pengajar')}}" class="sidebar-link {{ request()->routeIs('data_pengajar') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Manajemen Kajian Muslimah</span>
            </a>
            <a href="{{route('jadwal_kajian.index')}}" class="sidebar-link {{ request()->routeIs('jadwal_kajian.index') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal Kajian</span>
            </a>
            <a href="{{route('kalender')}}" class="sidebar-link {{ request()->routeIs('kalender') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>kalender Kajian</span>
            </a>
            <a href="{{route('data_berita')}}" class="sidebar-link {{ request()->routeIs('data_berita') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>Informasi & Berita</span>
            </a>
            
            <h6 class="px-5 pt-4 pb-2 text-xs font-bold text-gray-400 uppercase">Akun</h6>

            <a href="{{ route('profile.edit') }}" 
               class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i>
                <span>Profile</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-700 text-center">
        <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
        <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
    </div>
</nav>

<!-- Mobile toggle -->
<div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden"></div>

<style>
    .sidebar-link {
        @apply flex items-center px-5 py-2 text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white transition duration-200;
    }
    .sidebar-link i {
        @apply mr-3;
    }
    .sidebar-link.active {
        @apply bg-yellow-500 text-white;
    }
</style>
