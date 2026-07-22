<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
        $jumlahKategori = Kategori::count();
        $jumlahLokasi = Lokasi::count();
        $jumlahUser = User::count();

        $kondisiBaik = Barang::where('kondisi', 'Baik')->count();
        $kondisiRusakRingan = Barang::where('kondisi', 'Rusak Ringan')->count();
        $kondisiRusakBerat = Barang::where('kondisi', 'Rusak Berat')->count();

        $barangTerbaru = Barang::with(['kategori', 'lokasi'])->latest()->take(5)->get();

        // Barang dengan stok kritis (jumlah <= stok_minimum dan stok_minimum > 0)
        $stokKritis = Barang::with(['lokasi'])
            ->whereColumn('jumlah', '<=', 'stok_minimum')
            ->where('stok_minimum', '>', 0)
            ->orderBy('jumlah')
            ->get();


        // Data per kategori untuk bar chart
        $barangPerKategori = Barang::selectRaw('kategori_id, COUNT(*) as total')
            ->with('kategori')
            ->groupBy('kategori_id')
            ->get()
            ->map(fn($item) => [
                'label' => $item->kategori->nama_kategori ?? 'Lainnya',
                'total' => $item->total,
            ]);

        return view('dashboard', compact(
            'jumlahBarang',
            'jumlahKategori',
            'jumlahLokasi',
            'jumlahUser',
            'kondisiBaik',
            'kondisiRusakRingan',
            'kondisiRusakBerat',
            'barangTerbaru',
            'barangPerKategori',
            'stokKritis'
        ));
    }

    /**
     * Endpoint JSON untuk real-time chart polling.
     */
    public function stats()
    {
        return response()->json([
            'timestamp'        => now()->format('H:i:s'),
            'jumlahBarang'     => Barang::count(),
            'jumlahKategori'   => Kategori::count(),
            'jumlahLokasi'     => Lokasi::count(),
            'jumlahUser'       => User::count(),
            'kondisiBaik'      => Barang::where('kondisi', 'Baik')->count(),
            'kondisiRusakRingan' => Barang::where('kondisi', 'Rusak Ringan')->count(),
            'kondisiRusakBerat'  => Barang::where('kondisi', 'Rusak Berat')->count(),
        ]);
    }
}
