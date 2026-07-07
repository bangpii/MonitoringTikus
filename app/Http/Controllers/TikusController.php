<?php

namespace App\Http\Controllers;

use App\Models\EspSensor;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TikusController extends Controller
{
    /**
     * Display the Tikus dashboard with ESP32 sensor data
     */
    public function index()
    {
        $user = $this->getTikusUser();

        if ($user->role === 'petani') {
            return $this->petaniDashboard($user);
        }

        if ($user->role === 'admin') {
            return $this->adminDashboard($user);
        }

        if ($user->role === 'bpp') {
            return $this->bppDashboard($user);
        }
        $latestSensor = EspSensor::latest()->first();

        $sensors = EspSensor::selectRaw('device_id, MAX(id) as max_id')
            ->groupBy('device_id')
            ->get()
            ->map(function ($device) {
                return EspSensor::find($device->max_id);
            });

        $chartRecords = EspSensor::latest('id')->take(12)->get()->reverse();
        $chartData = [
            'labels' => $chartRecords->map(fn ($record) => $record->updated_at->format('d M H:i'))->all(),
            'counts' => $chartRecords->pluck('rat_count')->all(),
        ];

        return view('proyek.tikus.index', compact('latestSensor', 'sensors', 'chartData'));
    }

    /**
     * Admin dashboard
     */
    private function adminDashboard($user)
    {
        // Get all devices
        $sensors = EspSensor::selectRaw('device_id, MAX(id) as max_id')
            ->groupBy('device_id')
            ->get()
            ->map(function ($device) {
                return EspSensor::find($device->max_id);
            });

        // Get all documents
        $documents = Document::latest()->get();

        // Get all accounts
        $accounts = \App\Models\PortalUser::latest()->get();

        return view('proyek.tikus.admin.dashboard', compact('sensors', 'documents', 'accounts'));
    }

    /**
     * BPP dashboard
     */
    private function bppDashboard($user)
    {
        // Get all devices
        $sensors = EspSensor::selectRaw('device_id, MAX(id) as max_id')
            ->groupBy('device_id')
            ->get()
            ->map(function ($device) {
                return EspSensor::find($device->max_id);
            });

        // Get chart data - last 30 records per device
        $allDevices = EspSensor::selectRaw('DISTINCT device_id')
            ->pluck('device_id')
            ->toArray();

        $chartSeries = [];
        $chartLabels = [];

        foreach ($allDevices as $deviceId) {
            $records = EspSensor::where('device_id', $deviceId)
                ->latest('id')
                ->take(30)
                ->get()
                ->reverse();

            if ($records->count() > 0) {
                $chartSeries[] = [
                    'name' => $deviceId,
                    'data' => $records->pluck('rat_count')->toArray(),
                ];

                // Set labels from first device (all should have same timestamps)
                if (empty($chartLabels)) {
                    $chartLabels = $records->map(fn ($record) => $record->created_at->format('d M H:i:s'))->toArray();
                }
            }
        }

        $chartData = [
            'series' => $chartSeries,
            'labels' => $chartLabels,
        ];

        // Get all documents for review
        $documents = Document::latest()->get();

        return view('proyek.tikus.bpp.dashboard', compact('sensors', 'chartData', 'documents'));
    }

    /**
     * Petani dashboard - hanya 1 device
     */
    private function petaniDashboard($user)
    {
        if (!$user->device_id) {
            return view('proyek.tikus.index', [
                'latestSensor' => null,
                'sensors' => collect(),
                'chartData' => ['labels' => [], 'counts' => []],
                'isPetani' => true,
                'nothingMessage' => 'Device belum ditetapkan oleh admin.',
            ]);
        }

        $sensor = EspSensor::where('device_id', $user->device_id)
            ->latest()
            ->first();

        // Get chart data - last 30 records for time series
        $chartRecords = EspSensor::where('device_id', $user->device_id)
            ->latest('id')
            ->take(30)
            ->get()
            ->reverse();

        $chartData = [
            'labels' => $chartRecords->map(fn ($record) => $record->created_at->format('d M H:i:s'))->all(),
            'counts' => $chartRecords->pluck('rat_count')->all(),
        ];

        return view('proyek.tikus.petani.dashboard', compact('sensor', 'chartData'));
    }

    private function getTikusUser()
    {
        return view()->shared('tikusUser');
    }

    /**
     * Upload document (PDF only, max 5MB)
     */
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf|max:5120',
            'description' => 'nullable|string|max:255',
        ], [
            'document.required' => 'File PDF harus dipilih.',
            'document.mimes' => 'Hanya file PDF yang diperbolehkan.',
            'document.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $user = $this->getTikusUser();
        $file = $request->file('document');

        // Generate unique filename
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('tikus_documents', $filename, 'public');

        // Save to database
        Document::create([
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => $user->id,
            'description' => $request->input('description'),
        ]);

        return redirect()->route('tikus.index')->with('success', 'Dokumen berhasil diupload.');
    }

    /**
     * Download document
     */
    public function downloadDocument($id)
    {
        $document = Document::find($id);

        if (!$document) {
            abort(404);
        }

        return Storage::disk('public')->download($document->file_path, $document->original_name);
    }

    /**
     * Delete document
     */
    public function deleteDocument($id)
    {
        $document = Document::find($id);

        if (!$document) {
            abort(404);
        }

        // Delete from storage
        Storage::disk('public')->delete($document->file_path);

        // Delete from database
        $document->delete();

        return redirect()->route('tikus.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Update document status (BPP review)
     */
    public function updateDocumentStatus(Request $request, $id)
    {
        \Log::info('updateDocumentStatus called', [
            'id' => $id,
            'status' => $request->input('status'),
            'method' => $request->method(),
            'all_data' => $request->all()
        ]);

        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $document = Document::find($id);

        if (!$document) {
            abort(404);
        }

        $user = $this->getTikusUser();

        $updated = $document->update([
            'status' => $request->input('status'),
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        \Log::info('Document updated', [
            'document_id' => $id,
            'update_result' => $updated,
            'new_status' => $request->input('status')
        ]);

        return redirect()->back()->with('success', 'Status dokumen berhasil diperbarui.');
    }


    /**
     * Display all sensor data
     */
    public function getData()
    {
        $sensors = EspSensor::selectRaw('device_id, MAX(id) as max_id')
            ->groupBy('device_id')
            ->get()
            ->map(function ($record) {
                return EspSensor::find($record->max_id);
            });

        return view('proyek.tikus.data', compact('sensors'));
    }

    /**
     * Create/store new account
     */
    public function storeAccount(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:portal_users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petani,bpp',
            'device_id' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['name', 'email', 'role', 'device_id']);
        $data['password'] = \Illuminate\Support\Facades\Hash::make($request->input('password'));

        \App\Models\PortalUser::create($data);

        return redirect()->route('tikus.index')->with('success', 'Akun berhasil dibuat.');
    }

    /**
     * Update account
     */
    public function updateAccount(Request $request, $id)
    {
        $account = \App\Models\PortalUser::find($id);

        if (!$account) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:portal_users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,petani,bpp',
            'device_id' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['name', 'email', 'role', 'device_id']);

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->input('password'));
        }

        $account->update($data);

        return redirect()->route('tikus.index')->with('success', 'Akun berhasil diperbarui.');
    }

    /**
     * Delete account
     */
    public function deleteAccount($id)
    {
        $account = \App\Models\PortalUser::find($id);

        if (!$account) {
            abort(404);
        }

        // Prevent deleting current user
        if ($account->id === session('tikus_user_id')) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun yang sedang digunakan.');
        }

        $account->delete();

        return redirect()->route('tikus.index')->with('success', 'Akun berhasil dihapus.');
    }
}
