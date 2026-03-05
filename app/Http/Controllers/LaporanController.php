<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Display laporan kendaraan dengan filter
     */
    public function index(Request $request)
    {
        // Query builder
        $query = Vehicle::query();
        
        // Filter berdasarkan satuan_type (polres, polsek, pinjam_pakai)
        if ($request->filled('satuan_type')) {
            $query->where('satuan_type', $request->satuan_type);
        }
        
        // Filter berdasarkan kategori_roda
        if ($request->filled('kategori_roda')) {
            $query->where('kategori_roda', $request->kategori_roda);
        }
        
        // Filter berdasarkan kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        
        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        
        // Ambil data
        $vehicles = $query->orderBy('created_at', 'desc')->get();
        
        // Ambil daftar tahun untuk dropdown
        $tahun = Vehicle::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');
        
        return view('laporan', compact('vehicles', 'tahun'));
    }
    
    /**
     * Preview PDF
     */
    public function previewPDF(Request $request)
    {
        $query = Vehicle::query();
        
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
        
        $vehicles = $query->orderBy('created_at', 'desc')->get();
        
        $pdf = PDF::loadView('laporan-pdf', compact('vehicles'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->stream('laporan-kendaraan.pdf');
    }
    
    /**
     * Download PDF
     */
    public function exportPDF(Request $request)
    {
        $query = Vehicle::query();
        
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
        
        $vehicles = $query->orderBy('created_at', 'desc')->get();
        
        $pdf = PDF::loadView('laporan-pdf', compact('vehicles'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan-kendaraan-' . date('Y-m-d') . '.pdf');
    }
}