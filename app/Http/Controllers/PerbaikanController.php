<?php

namespace App\Http\Controllers;

use App\Models\Perbaikan;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PerbaikanController extends Controller
{
    public function index()
    {
        // Hanya ambil data perbaikan yang kategori kerusakan = Rusak Ringan
        $perbaikan = Perbaikan::with('vehicle')
            ->where('kategori_kerusakan', 'Rusak Ringan')
            ->latest()
            ->get();
            
        return view('perbaikan.index', compact('perbaikan'));
    }

    // ========================================
    // API ENDPOINT UNTUK FETCH DATA DENGAN FILTER
    // ========================================
    public function apiIndex(Request $request)
    {
        // Hanya ambil data Rusak Ringan
        $query = Perbaikan::with('vehicle')
            ->where('kategori_kerusakan', 'Rusak Ringan');
        
        // Filter Status
        if ($request->status && $request->status !== 'all') {
            $statusMap = [
                'menunggu' => 'Menunggu Perbaikan',
                'sedang' => 'Sedang Diperbaiki',
                'selesai' => 'Selesai Diperbaiki'
            ];
            $query->where('status_perbaikan', $statusMap[$request->status]);
        }
        
        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('vehicle', function($vq) use ($search) {
                    $vq->where('no_polisi', 'like', "%{$search}%");
                })
                ->orWhere('jenis_kerusakan', 'like', "%{$search}%")
                ->orWhere('bengkel_teknisi', 'like', "%{$search}%");
            });
        }
        
        $perbaikan = $query->latest()->get();
        
        // Format data untuk response
        $data = $perbaikan->map(function($item) {
            return [
                'id' => $item->id,
                'no_polisi' => $item->vehicle->no_polisi ?? '-',
                'kategori_roda' => $item->vehicle->kategori_roda ?? 'r2',
                'jenis_kerusakan' => $item->jenis_kerusakan,
                'kategori_kerusakan' => $item->kategori_kerusakan,
                'status_perbaikan' => $item->status_perbaikan,
                'tanggal_masuk' => date('d/m/Y', strtotime($item->tanggal_masuk))
            ];
        });
        
        return response()->json($data);
    }

    // ========================================
    // FORM 1: PROSES PERBAIKAN (Menunggu → Sedang)
    // ========================================
    public function proses($id)
    {
        $perbaikan = Perbaikan::with('vehicle')->findOrFail($id);
        
        // Validasi kategori kerusakan
        if ($perbaikan->kategori_kerusakan !== 'Rusak Ringan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini bukan kategori Rusak Ringan');
        }
        
        // Pastikan status masih "Menunggu Perbaikan"
        if ($perbaikan->status_perbaikan !== 'Menunggu Perbaikan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini sudah diproses sebelumnya');
        }
        
        return view('perbaikan.proses', compact('perbaikan'));
    }

    public function storeProses(Request $request, $id)
    {
        $perbaikan = Perbaikan::findOrFail($id);
        
        // Validasi - TANPA kategori_kerusakan karena sudah hardcoded
        $validated = $request->validate([
            'jenis_kerusakan' => 'required|string',
            'deskripsi_detail' => 'nullable|string',
            'foto_kerusakan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_masuk' => 'required|date',
            'bengkel_teknisi' => 'required|string',
            'estimasi_biaya' => 'nullable|numeric|min:0',
            'estimasi_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'catatan_tambahan' => 'nullable|string',
        ]);

        // Handle foto kerusakan
        if ($request->hasFile('foto_kerusakan')) {
            if ($perbaikan->foto_kerusakan) {
                Storage::disk('public')->delete($perbaikan->foto_kerusakan);
            }
            $validated['foto_kerusakan'] = $request->file('foto_kerusakan')->store('perbaikan', 'public');
        }

        // Convert estimasi_biaya dari format rupiah (1.500.000) ke integer
        if (isset($validated['estimasi_biaya']) && $validated['estimasi_biaya']) {
            // Hilangkan semua karakter non-digit
            $validated['estimasi_biaya'] = (int) preg_replace('/\D/', '', $request->estimasi_biaya);
        }

        // ✅ HARDCODE Kategori kerusakan = Rusak Ringan
        $validated['kategori_kerusakan'] = 'Rusak Ringan';
        
        // Update status ke "Sedang Diperbaiki"
        $validated['status_perbaikan'] = 'Sedang Diperbaiki';

        $perbaikan->update($validated);

        return redirect()->route('perbaikan.index')
            ->with('success', 'Perbaikan berhasil diproses! Status: Sedang Diperbaiki');
    }

    // ========================================
    // FORM 2: SELESAI PERBAIKAN (Sedang → Selesai)
    // ========================================
    public function selesai($id)
    {
        $perbaikan = Perbaikan::with('vehicle')->findOrFail($id);
        
        // Validasi kategori kerusakan
        if ($perbaikan->kategori_kerusakan !== 'Rusak Ringan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini bukan kategori Rusak Ringan');
        }
        
        // Pastikan status adalah "Sedang Diperbaiki"
        if ($perbaikan->status_perbaikan !== 'Sedang Diperbaiki') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini belum dalam status "Sedang Diperbaiki"');
        }
        
        return view('perbaikan.selesai', compact('perbaikan'));
    }

    public function storeSelesai(Request $request, $id)
    {
        $perbaikan = Perbaikan::findOrFail($id);
        
        // Validasi
        $validated = $request->validate([
            'biaya_aktual' => 'required|string',
            'tanggal_selesai' => 'required|date',
            'catatan_tambahan' => 'nullable|string',
        ]);

        // Convert biaya_aktual dari format rupiah ke integer
        $validated['biaya_aktual'] = (int) str_replace('.', '', $validated['biaya_aktual']);

        // Update status ke "Selesai Diperbaiki"
        $validated['status_perbaikan'] = 'Selesai Diperbaiki';

        $perbaikan->update($validated);

        // ✅ AUTO UPDATE KONDISI KENDARAAN JADI BB (BAIK)
        $vehicle = $perbaikan->vehicle;
        if ($vehicle) {
            $vehicle->update(['kondisi' => 'BB']);
        }

        return redirect()->route('perbaikan.index')
            ->with('success', 'Perbaikan selesai! Kondisi kendaraan telah diubah menjadi BAIK (BB)');
    }

    // ========================================
    // SHOW - DYNAMIC BERDASARKAN STATUS
    // ========================================
    public function show($id)
    {
        $perbaikan = Perbaikan::with('vehicle')->findOrFail($id);
        
        // Validasi kategori kerusakan
        if ($perbaikan->kategori_kerusakan !== 'Rusak Ringan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini bukan kategori Rusak Ringan');
        }
        
        // Redirect ke view yang sesuai berdasarkan status
        switch ($perbaikan->status_perbaikan) {
            case 'Menunggu Perbaikan':
                return view('perbaikan.show-menunggu', compact('perbaikan'));
            
            case 'Sedang Diperbaiki':
                return view('perbaikan.show-sedang', compact('perbaikan'));
            
            case 'Selesai Diperbaiki':
                return view('perbaikan.show-selesai', compact('perbaikan'));
            
            default:
                return view('perbaikan.show', compact('perbaikan'));
        }
    }

    // ========================================
    // EDIT (Hanya untuk status "Sedang Diperbaiki")
    // ========================================
    public function edit($id)
    {
        $perbaikan = Perbaikan::with('vehicle')->findOrFail($id);
        
        // Validasi kategori kerusakan
        if ($perbaikan->kategori_kerusakan !== 'Rusak Ringan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini bukan kategori Rusak Ringan');
        }
        
        // Hanya bisa edit kalau status "Sedang Diperbaiki"
        if ($perbaikan->status_perbaikan !== 'Sedang Diperbaiki') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini tidak bisa diedit');
        }
        
        return view('perbaikan.edit', compact('perbaikan'));
    }

    public function update(Request $request, $id)
    {
        $perbaikan = Perbaikan::findOrFail($id);
        
        // Validasi - TANPA kategori_kerusakan karena sudah hardcoded
        $validated = $request->validate([
            'jenis_kerusakan' => 'required|string',
            'deskripsi_detail' => 'nullable|string',
            'foto_kerusakan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_masuk' => 'required|date',
            'bengkel_teknisi' => 'required|string',
            'estimasi_biaya' => 'nullable|numeric|min:0',
            'estimasi_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'catatan_tambahan' => 'nullable|string',
        ]);

        if ($request->hasFile('foto_kerusakan')) {
            if ($perbaikan->foto_kerusakan) {
                Storage::disk('public')->delete($perbaikan->foto_kerusakan);
            }
            $validated['foto_kerusakan'] = $request->file('foto_kerusakan')->store('perbaikan', 'public');
        }

        // Convert estimasi_biaya
        if (isset($validated['estimasi_biaya']) && $validated['estimasi_biaya']) {
            $validated['estimasi_biaya'] = (int) preg_replace('/\D/', '', $request->estimasi_biaya);
        }

        // ✅ HARDCODE Kategori kerusakan = Rusak Ringan
        $validated['kategori_kerusakan'] = 'Rusak Ringan';

        $perbaikan->update($validated);

        return redirect()->route('perbaikan.index')
            ->with('success', 'Data perbaikan berhasil diupdate');
    }

    public function destroy($id)
    {
        $perbaikan = Perbaikan::findOrFail($id);
        
        // Validasi kategori kerusakan sebelum hapus
        if ($perbaikan->kategori_kerusakan !== 'Rusak Ringan') {
            return redirect()->route('perbaikan.index')
                ->with('error', 'Data perbaikan ini bukan kategori Rusak Ringan');
        }
        
        if ($perbaikan->foto_kerusakan) {
            Storage::disk('public')->delete($perbaikan->foto_kerusakan);
        }

        $perbaikan->delete();

        return redirect()->route('perbaikan.index')
            ->with('success', 'Data perbaikan berhasil dihapus');
    }

    // ========================================
    // LAPORAN PERBAIKAN
    // ========================================
    public function laporan()
    {
        // ✅ FIXED: Gunakan 'satuan_type' bukan 'unit_satuan'
        $units = Vehicle::select('satuan_type')
            ->distinct()
            ->whereNotNull('satuan_type')
            ->orderBy('satuan_type')
            ->pluck('satuan_type');
            
        $years = Perbaikan::selectRaw('YEAR(tanggal_masuk) as year')
            ->where('kategori_kerusakan', 'Rusak Ringan')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        
        return view('perbaikan.laporan', compact('units', 'years'));
    }

    // API untuk filter laporan
    public function apiLaporan(Request $request)
    {
        $query = Perbaikan::with('vehicle')
            ->where('kategori_kerusakan', 'Rusak Ringan');
        
        // Filter Unit
        if ($request->unit && $request->unit !== 'all') {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('satuan_type', $request->unit);
            });
        }
        
        // Filter Kategori Roda
        if ($request->kategori_roda && $request->kategori_roda !== 'all') {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('kategori_roda', strtoupper($request->kategori_roda));
            });
        }
        
        // Filter Status
        if ($request->status && $request->status !== 'all') {
            $statusMap = [
                'menunggu' => 'Menunggu Perbaikan',
                'sedang' => 'Sedang Diperbaiki',
                'selesai' => 'Selesai Diperbaiki'
            ];
            if (isset($statusMap[$request->status])) {
                $query->where('status_perbaikan', $statusMap[$request->status]);
            }
        }
        
        // Filter Tahun
        if ($request->tahun && $request->tahun !== 'all') {
            $query->whereYear('tanggal_masuk', $request->tahun);
        }
        
        $perbaikan = $query->orderBy('tanggal_masuk', 'desc')->get();
        
        // Format data untuk response
        $data = $perbaikan->map(function($item) {
            return [
                'id' => $item->id,
                'no_polisi' => $item->vehicle->no_polisi ?? '-',
                'satuan_type' => $item->vehicle->satuan_type ?? '-',
                'kategori_roda' => $item->vehicle->kategori_roda ?? 'r2',
                'jenis_kerusakan' => $item->jenis_kerusakan ?? '-',
                'status_perbaikan' => $item->status_perbaikan,
                'bengkel_teknisi' => $item->bengkel_teknisi ?? '-',
                'tanggal_masuk' => date('d/m/Y', strtotime($item->tanggal_masuk)),
                'biaya_aktual' => $item->biaya_aktual ?? 0
            ];
        });
        
        return response()->json($data);
    }

    public function laporanDownload(Request $request)
    {
        $query = Perbaikan::with('vehicle')
            ->where('kategori_kerusakan', 'Rusak Ringan');

        // Terapkan filter
        if ($request->unit && $request->unit !== 'all') {
            // ✅ FIXED: Gunakan 'satuan_type' bukan 'unit_satuan'
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('satuan_type', $request->unit);
            });
        }

        if ($request->kategori_roda && $request->kategori_roda !== 'all') {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('kategori_roda', strtoupper($request->kategori_roda));
            });
        }

        if ($request->status && $request->status !== 'all') {
            $statusMap = [
                'menunggu' => 'Menunggu Perbaikan',
                'sedang' => 'Sedang Diperbaiki',
                'selesai' => 'Selesai Diperbaiki'
            ];
            if (isset($statusMap[$request->status])) {
                $query->where('status_perbaikan', $statusMap[$request->status]);
            }
        }

        if ($request->tahun && $request->tahun !== 'all') {
            $query->whereYear('tanggal_masuk', $request->tahun);
        }

        $perbaikan = $query->orderBy('tanggal_masuk', 'desc')->get();

        $stats = [
            'total' => $perbaikan->count(),
            'menunggu' => $perbaikan->where('status_perbaikan', 'Menunggu Perbaikan')->count(),
            'sedang' => $perbaikan->where('status_perbaikan', 'Sedang Diperbaiki')->count(),
            'selesai' => $perbaikan->where('status_perbaikan', 'Selesai Diperbaiki')->count(),
            'total_biaya' => $perbaikan->where('status_perbaikan', 'Selesai Diperbaiki')->sum('biaya_aktual'),
        ];

        $filters = [
            'unit' => $request->unit ?? 'all',
            'kategori_roda' => $request->kategori_roda ?? 'all',
            'status' => $request->status ?? 'all',
            'tahun' => $request->tahun ?? 'all',
        ];

        $pdf = Pdf::loadView('perbaikan.laporan-pdf', compact('perbaikan', 'stats', 'filters'))
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan_Perbaikan_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}