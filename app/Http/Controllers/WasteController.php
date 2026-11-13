<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\WasteRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class WasteController extends Controller
{
    /**
     * Display a listing of waste records and dashboard summary.
     */
    public function index(Request $request): View|JsonResponse
    {
        // Ambil data penimbangan beserta relasi warga, diurutkan dari yang terbaru
        $records = WasteRecord::with('resident')
            ->orderBy('tanggal_timbang', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Hitung total ringkasan sampah untuk dashboard
        $totalOrganic = (float) WasteRecord::sum('organic_kg');
        $totalInorganic = (float) WasteRecord::sum('inorganic_kg');
        $totalResidue = (float) WasteRecord::sum('residue_kg');
        $grandTotal = round($totalOrganic + $totalInorganic + $totalResidue, 2);

        $summary = [
            'total_organic_kg' => round($totalOrganic, 2),
            'total_inorganic_kg' => round($totalInorganic, 2),
            'total_residue_kg' => round($totalResidue, 2),
            'grand_total_kg' => $grandTotal,
            
            // Hitung KK berdasarkan relasi data penimbangan yang aktif
            'total_residents' => WasteRecord::distinct()->count('resident_id'), 
            
            'total_records' => $records->count(),
        ];

        // Jika request via AJAX / Fetch API / REST Client
        if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Data rekapitulasi sampah berhasil diambil',
                'summary' => $summary,
                'data' => $records,
            ], 200);
        }

        // Tampilan Blade web biasa jika view tersedia
        if (view()->exists('index')) {
            return view('index', compact('records', 'summary'));
        }

        if (view()->exists('waste.index')) {
            return view('waste.index', compact('records', 'summary'));
        }

        // Fallback JSON jika view belum dibuat
        return response()->json([
            'success' => true,
            'summary' => $summary,
            'data' => $records,
        ]);
    }

    /**
     * Export waste records to CSV for KKN reporting.
     */
    public function exportCsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $fileName = 'rekap_sampah_kkn_' . date('Y-m-d_His') . '.csv';
        $records = WasteRecord::with('resident')
            ->orderBy('tanggal_timbang', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($records) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No',
                'Tanggal Timbang',
                'No KK',
                'Kepala Keluarga',
                'Alamat',
                'Jumlah Anggota',
                'Organik (Kg)',
                'Anorganik (Kg)',
                'Residu (Kg)',
                'Total (Kg)',
            ]);

            foreach ($records as $index => $item) {
                $total = (float) $item->organic_kg + (float) $item->inorganic_kg + (float) $item->residue_kg;
                fputcsv($handle, [
                    $index + 1,
                    $item->tanggal_timbang,
                    $item->resident->no_kk ?? '-',
                    $item->resident->kepala_keluarga ?? '-',
                    $item->resident->alamat ?? '-',
                    $item->resident->jumlah_anggota ?? '-',
                    number_format($item->organic_kg, 2, '.', ''),
                    number_format($item->inorganic_kg, 2, '.', ''),
                    number_format($item->residue_kg, 2, '.', ''),
                    number_format($total, 2, '.', ''),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Store a newly created waste record and resident.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'no_kk' => ['required', 'string', 'max:20'],
            'kepala_keluarga' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'jumlah_anggota' => ['nullable', 'integer', 'min:1'],
            'organic_kg' => ['required', 'numeric', 'min:0'],
            'inorganic_kg' => ['required', 'numeric', 'min:0'],
            'residue_kg' => ['required', 'numeric', 'min:0'],
            'tanggal_timbang' => ['nullable', 'date'],
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // 1. Simpan atau perbarui data warga berdasarkan nomor KK
                $resident = Resident::updateOrCreate(
                    ['no_kk' => $validated['no_kk']],
                    [
                        'kepala_keluarga' => $validated['kepala_keluarga'],
                        'alamat' => $validated['alamat'] ?? '-',
                        'jumlah_anggota' => $validated['jumlah_anggota'] ?? 1,
                    ]
                );

                // 2. Simpan data penimbangan sampah
                $wasteRecord = $resident->wasteRecords()->create([
                    'organic_kg' => $validated['organic_kg'] ?? 0,
                    'inorganic_kg' => $validated['inorganic_kg'] ?? 0,
                    'residue_kg' => $validated['residue_kg'] ?? 0,
                    'tanggal_timbang' => $validated['tanggal_timbang'] ?? now()->toDateString(),
                ]);

                // Muat relasi resident untuk response
                $wasteRecord->load('resident');

                if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Data penimbangan sampah berhasil disimpan',
                        'data' => $wasteRecord,
                    ], 201);
                }

                return redirect()->back()->with('success', 'Data penimbangan sampah berhasil disimpan!');
            });
        } catch (\Throwable $e) {
            Log::error('Error storing waste record: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data penimbangan sampah: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified waste record.
     */
    public function show(Request $request, int|string $id): View|JsonResponse
    {
        $wasteRecord = WasteRecord::with('resident')->findOrFail($id);

        if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'data' => $wasteRecord,
            ], 200);
        }

        if (view()->exists('waste.show')) {
            return view('waste.show', compact('wasteRecord'));
        }

        return response()->json([
            'success' => true,
            'data' => $wasteRecord,
        ]);
    }

    /**
     * Update the specified waste record and associated resident.
     */
    public function update(Request $request, int|string $id): JsonResponse|RedirectResponse
    {
        $wasteRecord = WasteRecord::with('resident')->findOrFail($id);

        $validated = $request->validate([
            'no_kk' => ['sometimes', 'required', 'string', 'max:20'],
            'kepala_keluarga' => ['sometimes', 'required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'jumlah_anggota' => ['nullable', 'integer', 'min:1'],
            'organic_kg' => ['sometimes', 'required', 'numeric', 'min:0'],
            'inorganic_kg' => ['sometimes', 'required', 'numeric', 'min:0'],
            'residue_kg' => ['sometimes', 'required', 'numeric', 'min:0'],
            'tanggal_timbang' => ['sometimes', 'required', 'date'],
        ]);

        try {
            return DB::transaction(function () use ($request, $validated, $wasteRecord) {
                // Perbarui data warga jika dikirimkan
                if ($wasteRecord->resident) {
                    $residentData = [];
                    if (isset($validated['no_kk'])) {
                        $residentData['no_kk'] = $validated['no_kk'];
                    }
                    if (isset($validated['kepala_keluarga'])) {
                        $residentData['kepala_keluarga'] = $validated['kepala_keluarga'];
                    }
                    if (array_key_exists('alamat', $validated)) {
                        $residentData['alamat'] = $validated['alamat'];
                    }
                    if (array_key_exists('jumlah_anggota', $validated)) {
                        $residentData['jumlah_anggota'] = $validated['jumlah_anggota'];
                    }

                    if (!empty($residentData)) {
                        $wasteRecord->resident->update($residentData);
                    }
                }

                // Perbarui data penimbangan sampah
                $wasteData = [];
                foreach (['organic_kg', 'inorganic_kg', 'residue_kg', 'tanggal_timbang'] as $field) {
                    if (isset($validated[$field])) {
                        $wasteData[$field] = $validated[$field];
                    }
                }

                if (!empty($wasteData)) {
                    $wasteRecord->update($wasteData);
                }

                $wasteRecord->load('resident');

                if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Data penimbangan sampah berhasil diperbarui',
                        'data' => $wasteRecord,
                    ], 200);
                }

                return redirect()->back()->with('success', 'Data penimbangan sampah berhasil diperbarui!');
            });
        } catch (\Throwable $e) {
            Log::error('Error updating waste record: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified waste record from storage.
     */
    public function destroy(Request $request, int|string $id): JsonResponse|RedirectResponse
    {
        try {
            $wasteRecord = WasteRecord::findOrFail($id);
            $wasteRecord->delete();

            if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data penimbangan sampah berhasil dihapus',
                ], 200);
            }

            return redirect()->back()->with('success', 'Data penimbangan sampah berhasil dihapus!');
        } catch (\Throwable $e) {
            Log::error('Error deleting waste record: ' . $e->getMessage());

            if ($request->wantsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus data: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the analytics dashboard (Ringkasan & Grafik saja).
     */
    public function dashboard(Request $request): View|JsonResponse
    {
        $records = WasteRecord::with('resident')
            ->orderBy('tanggal_timbang', 'asc')
            ->get();

        $totalOrganic = (float) WasteRecord::sum('organic_kg');
        $totalInorganic = (float) WasteRecord::sum('inorganic_kg');
        $totalResidue = (float) WasteRecord::sum('residue_kg');
        $grandTotal = round($totalOrganic + $totalInorganic + $totalResidue, 2);

        $summary = [
            'total_organic_kg' => round($totalOrganic, 2),
            'total_inorganic_kg' => round($totalInorganic, 2),
            'total_residue_kg' => round($totalResidue, 2),
            'grand_total_kg' => $grandTotal,
            'total_residents' => WasteRecord::distinct()->count('resident_id'),
            'total_records' => $records->count(),
        ];

        return view('dashboard', compact('records', 'summary'));
    }
}