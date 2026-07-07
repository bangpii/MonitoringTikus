<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Application')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Additional Styles -->
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3f0ff 0%, #e9d5ff 100%);
            min-height: 100vh;
        }
        html {
            scroll-behavior: smooth;
        }
        .navbar-gradient {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        }
        .primary-purple {
            color: #7c3aed;
        }
        .btn-primary-purple {
            background-color: #7c3aed;
            transition: all 0.3s ease;
        }
        .btn-primary-purple:hover {
            background-color: #6d28d9;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(124, 58, 237, 0.3);
        }
        .card-purple {
            border-left: 4px solid #7c3aed;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">
        @php
            $role = isset($tikusUser) ? ($tikusUser->role ?? 'admin') : 'admin';
            $hideSidebar = request()->routeIs('tikus.login') || request()->routeIs('tikus.login.post') || request()->routeIs('login');
        @endphp

        @if(!$hideSidebar)
            <aside id="sidebar" class="fixed md:static left-0 top-0 h-screen w-64 bg-gradient-to-b from-purple-600 to-purple-800 text-white shadow-lg transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 overflow-y-auto">
                <div class="p-6 border-b border-purple-500">
                    <h1 class="text-2xl font-bold">GAPOKTAN KASINDIR</h1>
                    <p class="text-xs text-purple-200 mt-1">Sistem Monitoring Device</p>
                </div>

                <div class="p-4 bg-purple-700 mx-3 mt-4 rounded-lg">
                    <p class="text-xs text-purple-200">Login Sebagai:</p>
                    <p class="text-sm font-semibold">{{ $tikusUser->name ?? 'Admin' }}</p>
                    <p class="text-xs text-purple-300">
                        @if($role === 'admin')
                            👨‍💼 Administrator
                        @elseif($role === 'petani')
                            🚜 Petani
                        @else
                            📋 BPP
                        @endif
                    </p>
                </div>

                <nav class="mt-6 px-3 space-y-2">
                    @if($role === 'petani')
                        <a href="#pembacaan-device" data-target="pembacaan-device" onclick="showSection(event, 'pembacaan-device')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📱 Pembacaan Device
                        </a>
                        <a href="#grafik-populasi" data-target="grafik-populasi" onclick="showSection(event, 'grafik-populasi')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📈 Grafik Populasi Tikus
                        </a>
                        <a href="#informasi-device" data-target="informasi-device" onclick="showSection(event, 'informasi-device')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            ℹ️ Informasi Device
                        </a>
                        <a href="#rekomendasi" data-target="rekomendasi" onclick="showSection(event, 'rekomendasi')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            💡 Rekomendasi Pengendalian
                        </a>
                    @elseif($role === 'admin')
                        <a href="#semua-perangkat" data-target="semua-perangkat" onclick="showSection(event, 'semua-perangkat')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📋 Daftar Semua Perangkat
                        </a>
                        <a href="#upload-dokumen" data-target="upload-dokumen" onclick="showSection(event, 'upload-dokumen')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📤 Upload Dokumen
                        </a>
                        <a href="#daftar-dokumen" data-target="daftar-dokumen" onclick="showSection(event, 'daftar-dokumen')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📁 Daftar Dokumen
                        </a>
                        <a href="#manajemen-akun" data-target="manajemen-akun" onclick="showSection(event, 'manajemen-akun')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            👥 Manajemen Akun
                        </a>
                        <a href="#dokumentasi-api" data-target="dokumentasi-api" onclick="showSection(event, 'dokumentasi-api')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📚 Dokumentasi API
                        </a>
                    @elseif($role === 'bpp')
                        <a href="#semua-perangkat" data-target="semua-perangkat" onclick="showSection(event, 'semua-perangkat')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📋 Daftar Semua Perangkat
                        </a>
                        <a href="#grafik-populasi" data-target="grafik-populasi" onclick="showSection(event, 'grafik-populasi')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📈 Grafik Populasi Tikus
                        </a>
                        <a href="#review-dokumen" data-target="review-dokumen" onclick="showSection(event, 'review-dokumen')" class="sidebar-link block px-4 py-3 rounded-lg hover:bg-purple-700 transition text-sm font-semibold">
                            📝 Review Dokumen
                        </a>
                    @endif
                </nav>

                <div class="p-3 mt-4">
                    <form method="POST" action="{{ route('tikus.logout') }}">
                        @csrf
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-2">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 flex flex-col">
                <div class="md:hidden bg-white border-b border-gray-200 p-4 flex items-center justify-between sticky top-0 z-20">
                    <button onclick="toggleSidebar()" class="bg-purple-600 hover:bg-purple-700 text-white p-2 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
                    <span class="text-sm text-gray-600">{{ ucfirst($role) }}</span>
                </div>

                <main class="flex-1 p-4 md:p-8">
                    @yield('content')
                </main>
            </div>
        @else
            <main class="flex-1 w-full">
                @yield('content')
            </main>
        @endif
    </div>

    @if(!$hideSidebar)
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 md:hidden hidden z-30" onclick="closeSidebar()"></div>
    @endif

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

        function showSection(event, targetId) {
            if (event) event.preventDefault();
            closeSidebar();

            document.querySelectorAll('.dashboard-section').forEach(function (section) {
                section.classList.add('hidden');
            });

            const target = document.getElementById(targetId);
            if (target) {
                target.classList.remove('hidden');
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            document.querySelectorAll('.sidebar-link').forEach(function (link) {
                link.classList.remove('bg-purple-700');
            });
            const activeLink = document.querySelector('.sidebar-link[data-target="' + targetId + '"]');
            if (activeLink) {
                activeLink.classList.add('bg-purple-700');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const sections = document.querySelectorAll('.dashboard-section');
            if (sections.length > 0) {
                sections.forEach(function (section, index) {
                    if (index !== 0) {
                        section.classList.add('hidden');
                    }
                });
                const firstTarget = sections[0].id;
                const firstLink = document.querySelector('.sidebar-link[data-target="' + firstTarget + '"]');
                if (firstLink) {
                    firstLink.classList.add('bg-purple-700');
                }
            }
        });
    </script>

    @stack('scripts')
</body>
</html>