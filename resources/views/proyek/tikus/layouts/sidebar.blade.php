<!-- Hamburger Button (Mobile) -->
<button 
    onclick="toggleSidebar()" 
    class="md:hidden fixed top-4 left-4 z-50 bg-purple-600 hover:bg-purple-700 text-white p-2 rounded-lg"
    id="hamburgerBtn"
>
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>

<!-- Sidebar -->
<aside id="sidebar" class="fixed md:static left-0 top-0 h-screen w-64 bg-gradient-to-b from-purple-600 to-purple-800 text-white shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 overflow-y-auto">
    <!-- Logo/Header -->
    <div class="p-6 border-b border-purple-500">
        <h1 class="text-2xl font-bold">🌾 Monitoring Tikus</h1>
        <p class="text-xs text-purple-200 mt-1">Sistem Monitoring Device</p>
    </div>

    <!-- User Info -->
    <div class="p-4 bg-purple-700 mx-3 mt-4 rounded-lg">
        <p class="text-xs text-purple-200">Login Sebagai:</p>
        <p class="text-sm font-semibold">{{ $tikusUser->name }}</p>
        <p class="text-xs text-purple-300">
            @if($tikusUser->role === 'admin')
                👨‍💼 Administrator
            @elseif($tikusUser->role === 'petani')
                🚜 Petani
            @else
                📋 BPP
            @endif
        </p>
    </div>

    <!-- Navigation Menu -->
    <nav class="mt-6 px-3 space-y-2">
        @if($tikusUser->role === 'petani')
            <!-- Petani Menu -->
            <a href="#pembacaan-device" onclick="scrollToSection(event, 'pembacaan-device')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📱 Pembacaan Device
            </a>
            <a href="#grafik-populasi" onclick="scrollToSection(event, 'grafik-populasi')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📈 Grafik Populasi Tikus
            </a>
            <a href="#informasi-device" onclick="scrollToSection(event, 'informasi-device')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                ℹ️ Informasi Device
            </a>
            <a href="#rekomendasi" onclick="scrollToSection(event, 'rekomendasi')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                💡 Rekomendasi Pengendalian
            </a>
        @elseif($tikusUser->role === 'admin')
            <!-- Admin Menu -->
            <a href="#semua-perangkat" onclick="scrollToSection(event, 'semua-perangkat')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📋 Daftar Semua Perangkat
            </a>
            <a href="#upload-dokumen" onclick="scrollToSection(event, 'upload-dokumen')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📤 Upload Dokumen
            </a>
            <a href="#daftar-dokumen" onclick="scrollToSection(event, 'daftar-dokumen')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📁 Daftar Dokumen
            </a>
            <a href="#manajemen-akun" onclick="scrollToSection(event, 'manajemen-akun')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                👥 Manajemen Akun
            </a>
            <a href="#dokumentasi-api" onclick="scrollToSection(event, 'dokumentasi-api')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📚 Dokumentasi API
            </a>
        @elseif($tikusUser->role === 'bpp')
            <!-- BPP Menu -->
            <a href="#semua-perangkat" onclick="scrollToSection(event, 'semua-perangkat')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📋 Daftar Semua Perangkat
            </a>
            <a href="#grafik-populasi" onclick="scrollToSection(event, 'grafik-populasi')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📈 Grafik Populasi Tikus
            </a>
            <a href="#review-dokumen" onclick="scrollToSection(event, 'review-dokumen')" class="nav-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                📝 Review Dokumen
            </a>
        @endif
    </nav>

    <!-- Divider -->
    <div class="mt-8 px-3">
        <div class="border-t border-purple-500"></div>
    </div>

    <!-- Logout Button -->
    <div class="p-3 mt-4">
        <form method="POST" action="{{ route('tikus.logout') }}">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2">
                🚪 Logout
            </button>
        </form>
    </div>
</aside>

<!-- Overlay untuk mobile -->
<div 
    id="sidebarOverlay" 
    class="fixed inset-0 bg-black bg-opacity-50 md:hidden hidden z-30"
    onclick="closeSidebar()"
></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
}

function scrollToSection(event, sectionId) {
    event.preventDefault();
    closeSidebar();
    
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
        
        // Update active nav link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('bg-purple-700');
        });
        event.target.closest('a').classList.add('bg-purple-700');
    }
}
</script>