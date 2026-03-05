<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Perbaikan;  
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VehicleController extends Controller
{
    // API untuk mendapatkan data dengan filter
    public function getDataFiltered(Request $request)
    {
        $query = Vehicle::query();

        // Filter by satuan_type (polres/polsek/pinjam_pakai)
        if ($request->filled('satuan_type')) {
            $query->where('satuan_type', $request->satuan_type);
        }

        // Filter by kategori_roda (r2/r4/r6)
        if ($request->filled('kategori_roda')) {
            $query->where('kategori_roda', $request->kategori_roda);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('satfung', 'like', "%{$search}%")
                  ->orWhere('merek', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('no_polisi', 'like', "%{$search}%")
                  ->orWhere('nama_pengguna', 'like', "%{$search}%")
                  ->orWhere('tahun', 'like', "%{$search}%")
                  ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->orderBy('id', 'asc')->get();

        return response()->json([
            'success' => true,
            'data' => $vehicles,
            'count' => $vehicles->count()
        ]);
    }

    // PREVIEW PDF (Buka di browser)
    public function previewPdf(Request $request)
    {
        $query = Vehicle::query();
        
        // Apply filters from request
        if ($request->filled('satuan_type')) {
            $query->where('satuan_type', $request->satuan_type);
        }
        
        if ($request->filled('kategori_roda')) {
            $query->where('kategori_roda', $request->kategori_roda);
        }
        
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        
        $vehicles = $query->orderBy('id', 'asc')->get();
        
        $pdf = Pdf::loadView('laporan-pdf', compact('vehicles'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->stream('Laporan-Kendaraan-' . date('Y-m-d') . '.pdf');
    }

    // DOWNLOAD PDF (Langsung download)
    public function exportPdf(Request $request)
    {
        $query = Vehicle::query();
        
        // Apply filters from request
        if ($request->filled('satuan_type')) {
            $query->where('satuan_type', $request->satuan_type);
        }
        
        if ($request->filled('kategori_roda')) {
            $query->where('kategori_roda', $request->kategori_roda);
        }
        
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        
        $vehicles = $query->orderBy('id', 'asc')->get();
        
        $pdf = Pdf::loadView('laporan-pdf', compact('vehicles'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('Laporan-Kendaraan-' . date('Y-m-d') . '.pdf');
    }

    // Halaman Dashboard
    public function dashboard()
    {
        $total = Vehicle::count();
        $kondisiBaik = Vehicle::where('kondisi', 'BB')->count();
        $rusakRingan = Vehicle::where('kondisi', 'RR')->count();
        $rusakBerat = Vehicle::where('kondisi', 'RB')->count();
        $totalPengguna = Vehicle::distinct('nama_pengguna')->count('nama_pengguna');
        $totalSatuan = Vehicle::distinct('satfung')->count('satfung');
        
        $latestVehicles = Vehicle::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'total',
            'kondisiBaik',
            'rusakRingan',
            'rusakBerat',
            'totalPengguna',
            'totalSatuan',
            'latestVehicles'
        ));
    }

    // Halaman Pengelolaan (Data Kendaraan)
    public function index()
    {
        $vehicles = Vehicle::orderBy('id', 'asc')->get();
        return view('pengelolaan', compact('vehicles'));
    }

    // Halaman Form Create
    public function create()
    {
        return view('create');
    }

    // Halaman Form Edit
    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('edit', compact('vehicle'));
    }

    // Detail Kendaraan
    public function show($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('detail', compact('vehicle'));
    }

    // ========================================
    //  SIMPAN DATA BARU (AUTO CREATE PERBAIKAN)
    // ========================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'satuan_type' => 'required|in:polres,polsek,pinjam_pakai',
            'kategori_roda' => 'required|in:r2,r4,r6',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'satfung' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'no_mesin' => 'required|string|max:255',
            'no_rangka' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'bahan_bakar' => 'required|string|max:255',
            'kondisi' => 'required|in:BB,RR,RB',
            'no_polisi' => 'required|string|max:255|unique:vehicles,no_polisi',
            'nup' => 'required|string|max:255',
            'nama_pengguna' => 'required|string|max:255',
        ], [
            'satuan_type.required' => 'Satuan Type wajib dipilih',
            'kategori_roda.required' => 'Kategori Roda wajib dipilih',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus JPEG, JPG, atau PNG',
            'foto.max' => 'Ukuran foto maksimal 2MB',
            'satfung.required' => 'Satfung Pengguna wajib diisi',
            'merek.required' => 'Merek wajib diisi',
            'type.required' => 'Type wajib diisi',
            'tahun.required' => 'Tahun Pembuatan wajib diisi',
            'tahun.max' => 'Tahun maksimal 4 karakter',
            'no_mesin.required' => 'Nomor Mesin wajib diisi',
            'no_rangka.required' => 'Nomor Rangka wajib diisi',
            'warna.required' => 'Warna wajib diisi',
            'bahan_bakar.required' => 'Jenis Bahan Bakar wajib diisi',
            'kondisi.required' => 'Kondisi wajib dipilih',
            'kondisi.in' => 'Kondisi harus BB, RR, atau RB',
            'no_polisi.required' => 'Nomor Polisi wajib diisi',
            'no_polisi.unique' => 'Nomor Polisi sudah terdaftar',
            'nup.required' => 'NUP wajib diisi',
            'nama_pengguna.required' => 'Nama Pengguna wajib diisi',
        ]);

        // Handle Upload Foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/vehicles'), $filename);
            $validated['foto'] = $filename;
        }

        // Simpan data kendaraan
        $vehicle = Vehicle::create($validated);

        //  AUTO CREATE PERBAIKAN jika kondisi RR atau RB
        if (in_array($vehicle->kondisi, ['RR', 'RB'])) {
            Perbaikan::create([
                'vehicle_id' => $vehicle->id,
                'kategori_kerusakan' => $vehicle->kondisi == 'RR' ? 'Rusak Ringan' : 'Rusak Berat',
                'jenis_kerusakan' => 'Perlu pengecekan lebih lanjut',
                'bengkel_teknisi' => 'Belum ditentukan',
                'status_perbaikan' => 'Menunggu Perbaikan',
                'tanggal_masuk' => now()->toDateString(),
            ]);
        }

        return redirect()->route('pengelolaan')->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    // ========================================
    //  UPDATE DATA (AUTO CREATE PERBAIKAN JIKA KONDISI BERUBAH)
    // ========================================
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $kondisiLama = $vehicle->kondisi; // Simpan kondisi lama

        $validated = $request->validate([
            'satuan_type' => 'required|in:polres,polsek,pinjam_pakai',
            'kategori_roda' => 'required|in:r2,r4,r6',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'satfung' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'tahun' => 'required|string|max:4',
            'no_mesin' => 'required|string|max:255',
            'no_rangka' => 'required|string|max:255',
            'warna' => 'required|string|max:255',
            'bahan_bakar' => 'required|string|max:255',
            'kondisi' => 'required|in:BB,RR,RB',
            'no_polisi' => 'required|string|max:255|unique:vehicles,no_polisi,' . $id,
            'nup' => 'required|string|max:255',
            'nama_pengguna' => 'required|string|max:255',
        ], [
            'satuan_type.required' => 'Satuan Type wajib dipilih',
            'kategori_roda.required' => 'Kategori Roda wajib dipilih',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus JPEG, JPG, atau PNG',
            'foto.max' => 'Ukuran foto maksimal 2MB',
            'satfung.required' => 'Satfung Pengguna wajib diisi',
            'merek.required' => 'Merek wajib diisi',
            'type.required' => 'Type wajib diisi',
            'tahun.required' => 'Tahun Pembuatan wajib diisi',
            'tahun.max' => 'Tahun maksimal 4 karakter',
            'no_mesin.required' => 'Nomor Mesin wajib diisi',
            'no_rangka.required' => 'Nomor Rangka wajib diisi',
            'warna.required' => 'Warna wajib diisi',
            'bahan_bakar.required' => 'Jenis Bahan Bakar wajib diisi',
            'kondisi.required' => 'Kondisi wajib dipilih',
            'kondisi.in' => 'Kondisi harus BB, RR, atau RB',
            'no_polisi.required' => 'Nomor Polisi wajib diisi',
            'no_polisi.unique' => 'Nomor Polisi sudah terdaftar',
            'nup.required' => 'NUP wajib diisi',
            'nama_pengguna.required' => 'Nama Pengguna wajib diisi',
        ]);

        // Handle Upload Foto Baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($vehicle->foto && file_exists(public_path('uploads/vehicles/' . $vehicle->foto))) {
                unlink(public_path('uploads/vehicles/' . $vehicle->foto));
            }
            
            // Upload foto baru
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/vehicles'), $filename);
            $validated['foto'] = $filename;
        }

        // Update data kendaraan
        $vehicle->update($validated);

        //  LOGIC BARU: AUTO HANDLE SEMUA PERUBAHAN KONDISI
        
        //  Jika kondisi BERUBAH dari BB ke RR/RB → CREATE perbaikan baru
        if ($kondisiLama == 'BB' && in_array($vehicle->kondisi, ['RR', 'RB'])) {
            Perbaikan::create([
                'vehicle_id' => $vehicle->id,
                'kategori_kerusakan' => $vehicle->kondisi == 'RR' ? 'Rusak Ringan' : 'Rusak Berat',
                'jenis_kerusakan' => 'Perlu pengecekan lebih lanjut',
                'bengkel_teknisi' => 'Belum ditentukan',
                'status_perbaikan' => 'Menunggu Perbaikan',
                'tanggal_masuk' => now()->toDateString(),
            ]);
        }
        
        //  Jika kondisi BERUBAH dari RR ke RB atau sebaliknya → UPDATE kategori perbaikan
        elseif ($kondisiLama != $vehicle->kondisi && in_array($kondisiLama, ['RR', 'RB']) && in_array($vehicle->kondisi, ['RR', 'RB'])) {
            $existingPerbaikan = Perbaikan::where('vehicle_id', $vehicle->id)
                ->whereIn('status_perbaikan', ['Menunggu Perbaikan', 'Sedang Diperbaiki'])
                ->first();
            
            if ($existingPerbaikan) {
                $existingPerbaikan->update([
                    'kategori_kerusakan' => $vehicle->kondisi == 'RR' ? 'Rusak Ringan' : 'Rusak Berat'
                ]);
            }
        }
        
        //  Jika kondisi TETAP RR/RB tapi belum ada data perbaikan → CREATE
        elseif (in_array($vehicle->kondisi, ['RR', 'RB'])) {
            $hasPerbaikan = Perbaikan::where('vehicle_id', $vehicle->id)
                ->whereIn('status_perbaikan', ['Menunggu Perbaikan', 'Sedang Diperbaiki'])
                ->exists();
            
            if (!$hasPerbaikan) {
                Perbaikan::create([
                    'vehicle_id' => $vehicle->id,
                    'kategori_kerusakan' => $vehicle->kondisi == 'RR' ? 'Rusak Ringan' : 'Rusak Berat',
                    'jenis_kerusakan' => 'Perlu pengecekan lebih lanjut',
                    'bengkel_teknisi' => 'Belum ditentukan',
                    'status_perbaikan' => 'Menunggu Perbaikan',
                    'tanggal_masuk' => now()->toDateString(),
                ]);
            }
        }

        return redirect()->route('pengelolaan')->with('success', 'Data kendaraan berhasil diupdate!');
    }

    // Hapus data
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        // Hapus foto jika ada
        if ($vehicle->foto && file_exists(public_path('uploads/vehicles/' . $vehicle->foto))) {
            unlink(public_path('uploads/vehicles/' . $vehicle->foto));
        }
        
        $vehicle->delete();

        return redirect()->route('pengelolaan')->with('success', 'Data kendaraan berhasil dihapus!');
    }

    // Halaman Laporan
    public function laporan(Request $request)
    {
        $query = Vehicle::query();
        
        // Filter Satuan Type
        if ($request->filled('satuan_type')) {
            $query->where('satuan_type', $request->satuan_type);
        }
        
        // Filter Kategori Roda
        if ($request->filled('kategori_roda')) {
            $query->where('kategori_roda', $request->kategori_roda);
        }
        
        // Filter Satfung
        if ($request->filled('satfung')) {
            $query->where('satfung', $request->satfung);
        }
        
        // Filter Kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        // Filter Tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        
        $vehicles = $query->orderBy('id', 'asc')->get();
        
        // Data untuk filter dropdown
        $satfungs = Vehicle::distinct('satfung')->pluck('satfung');
        $tahun = Vehicle::distinct('tahun')->orderBy('tahun', 'desc')->pluck('tahun');
        
        return view('laporan', compact('vehicles', 'satfungs', 'tahun'));
    }
}