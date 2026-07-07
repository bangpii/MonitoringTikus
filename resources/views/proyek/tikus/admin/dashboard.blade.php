@extends('layouts.tikus')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-0">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">👨‍💼 Dashboard Admin</h2>
        <p class="text-gray-600 mt-2">Kelola semua device, dokumen, dan akun.</p>
    </div>

            @if(session('success'))
                <div class="mb-8 bg-green-50 border border-green-200 rounded-xl p-4">
                    <p class="text-green-800">✅ {{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 rounded-xl p-4">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-red-800">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. Daftar Semua Perangkat -->
            <div id="semua-perangkat" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">📋 Daftar Semua Perangkat</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-purple-600 text-white">
                    <tr>
                        <th class="px-4 py-3">Device ID</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Getaran</th>
                        <th class="px-4 py-3">Suara</th>
                        <th class="px-4 py-3">Speaker</th>
                        <th class="px-4 py-3">Tikus</th>
                        <th class="px-4 py-3">Update</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sensors as $sensor)
                        <tr class="hover:bg-purple-50 transition">
                            <td class="px-4 py-3 font-mono text-sm">{{ $sensor->device_id }}</td>
                            <td class="px-4 py-3">{{ $sensor->location ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $sensor->vibration_status ? '⚠️ Ya' : '✅ Tidak' }}</td>
                            <td class="px-4 py-3">{{ $sensor->sound_status ? '🔊 Ya' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">{{ isset($sensor->speaker_status) && $sensor->speaker_status ? '🔈 Aktif' : '🔇 Tidak' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold">
                                    {{ $sensor->rat_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $sensor->updated_at->format('d-m H:i') }}</td>
                            <td class="px-4 py-3 text-center text-sm">
                                @if($sensor->updated_at->diffInMinutes() < 5)
                                    <span class="text-green-600 font-bold">🟢 Online</span>
                                @elseif($sensor->updated_at->diffInMinutes() < 15)
                                    <span class="text-yellow-600 font-bold">🟡 Idle</span>
                                @else
                                    <span class="text-red-600 font-bold">🔴 Offline</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada device.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Upload Dokumen PDF -->
    <div id="upload-dokumen" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📤 Upload Dokumen</h2>
        <form method="POST" action="{{ route('tikus.upload-document') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2" for="document">
                    File PDF <span class="text-red-600">*</span>
                </label>
                <input 
                    id="document" 
                    name="document" 
                    type="file" 
                    accept=".pdf" 
                    required 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                />
                <p class="text-xs text-gray-500 mt-1">Format: PDF | Ukuran maksimal: 5MB</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2" for="description">
                    Deskripsi (Opsional)
                </label>
                <input 
                    id="description" 
                    name="description" 
                    type="text" 
                    placeholder="Contoh: Laporan Bulanan Juni 2026"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500"
                />
            </div>

            <button type="submit" class="inline-flex items-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-xl transition">
                📤 Upload
            </button>
        </form>
    </div>

    <!-- 3. Status Berkas -->
    <div id="daftar-dokumen" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📁 Daftar Dokumen</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-700">Nama File</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Deskripsi</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Ukuran</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Diupload Oleh</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Review Oleh</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Tanggal</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-sm">
                                📄 {{ $doc->original_name }}
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $doc->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ number_format($doc->file_size / 1024, 2) }} KB</td>
                            <td class="px-4 py-3 text-sm">{{ $doc->uploadedBy->name }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if($doc->status === 'pending')
                                    <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                                @elseif($doc->status === 'diterima')
                                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">✅ Diterima</span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">❌ Ditolak</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $doc->reviewedBy?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $doc->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3 text-sm space-x-2">
                                <a 
                                    href="{{ route('tikus.download-document', $doc->id) }}" 
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition"
                                >
                                    ⬇️ Download
                                </a>
                                <form 
                                    method="POST" 
                                    action="{{ route('tikus.delete-document', $doc->id) }}" 
                                    class="inline-block"
                                    onsubmit="return confirm('Yakin hapus dokumen ini?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada dokumen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Manajemen Akun -->
    <div id="manajemen-akun" class="dashboard-section bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <h2 class="text-2xl font-bold text-gray-800">👥 Manajemen Akun</h2>
            <button 
                onclick="document.getElementById('addAccountModal').classList.toggle('hidden')" 
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition"
            >
                ➕ Tambah Akun
            </button>
        </div>

        <!-- Add Account Modal -->
        <div id="addAccountModal" class="hidden mb-6 bg-green-50 border border-green-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah Akun Baru</h3>
            <form method="POST" action="{{ route('tikus.store-account') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama <span class="text-red-600">*</span></label>
                        <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Nama Lengkap">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="email@example.com">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Minimal 6 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Role <span class="text-red-600">*</span></label>
                        <select name="role" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="petani">Petani</option>
                            <option value="bpp">BPP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Device ID (Untuk Petani)</label>
                        <input type="text" name="device_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Contoh: ESP32_001">
                        <p class="text-xs text-gray-500 mt-1">Hanya diisi untuk role Petani</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition">
                        ✅ Buat Akun
                    </button>
                    <button type="button" onclick="document.getElementById('addAccountModal').classList.add('hidden')" class="inline-flex items-center bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg transition">
                        ❌ Batal
                    </button>
                </div>
            </form>
        </div>

        <!-- Accounts Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-100">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-gray-700">Nama</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Email</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Role</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Device ID</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Dibuat</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($accounts as $account)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-4 py-3">{{ $account->name }}</td>
                            <td class="px-4 py-3 font-mono text-sm">{{ $account->email }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                    @if($account->role === 'admin') bg-red-100 text-red-800
                                    @elseif($account->role === 'petani') bg-green-100 text-green-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ ucfirst($account->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono text-sm">{{ $account->device_id ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $account->created_at->format('d-m-Y') }}</td>
                            <td class="px-4 py-3 text-sm space-x-2">
                                <button 
                                    onclick="openEditModal({{ json_encode($account) }})" 
                                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-3 rounded transition text-xs"
                                >
                                    ✏️ Edit
                                </button>
                                <form method="POST" action="{{ route('tikus.delete-account', $account->id) }}" class="inline-block" onsubmit="return confirm('Yakin hapus akun ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-1 px-3 rounded transition text-xs">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada akun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Account Modal -->
    <div id="editAccountModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Akun</h3>
            <form id="editAccountForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama <span class="text-red-600">*</span></label>
                    <input type="text" id="editName" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email <span class="text-red-600">*</span></label>
                    <input type="email" id="editEmail" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password (Kosongkan jika tidak ingin diubah)</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Role <span class="text-red-600">*</span></label>
                    <select id="editRole" name="role" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="admin">Admin</option>
                        <option value="petani">Petani</option>
                        <option value="bpp">BPP</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Device ID (Untuk Petani)</label>
                    <input type="text" id="editDeviceId" name="device_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: ESP32_001">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition flex-1">
                        ✅ Simpan
                    </button>
                    <button type="button" onclick="closeEditModal()" class="inline-flex items-center bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg transition flex-1">
                        ❌ Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openEditModal(account) {
        document.getElementById('editName').value = account.name;
        document.getElementById('editEmail').value = account.email;
        document.getElementById('editRole').value = account.role;
        document.getElementById('editDeviceId').value = account.device_id || '';
        document.getElementById('editAccountForm').action = '{{ url("/proyek/tikus/account") }}/' + account.id;
        document.getElementById('editAccountModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editAccountModal').classList.add('hidden');
    }
    </script>

    <!-- 5. API Documentation -->
    <div id="dokumentasi-api" class="dashboard-section bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📚 Dokumentasi API</h2>
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>POST</strong> /api/tikus/sensor/store</p>
                <p class="text-xs text-gray-600 mt-1">Mengirim data sensor baru (vibration_status, sound_status, speaker_status, rat_count, location)</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>GET</strong> /api/tikus/sensor/latest/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Ambil data sensor terbaru dari device</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>GET</strong> /api/tikus/sensor/all</p>
                <p class="text-xs text-gray-600 mt-1">Ambil semua data sensor terbaru</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>PUT</strong> /api/tikus/sensor/speaker-status/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Update status speaker (true/false)</p>
            </div>
            <div class="bg-gray-50 p-4 rounded border border-gray-200">
                <p class="text-sm font-mono text-gray-700"><strong>POST</strong> /api/tikus/sensor/toggle-speaker/{device_id}</p>
                <p class="text-xs text-gray-600 mt-1">Toggle status speaker (aktif/tidak aktif)</p>
            </div>
            </div>
        </div>
    </div>
@endsection