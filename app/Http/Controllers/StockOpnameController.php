<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with('dibuatOleh')
            ->latest()
            ->paginate(10);

        return view('stock-opname.index', compact('opnames'));
    }

    /**
     * [ADMIN] Form buat sesi opname baru (hanya header, tanpa input stok fisik)
     */
    public function create()
    {
        $kodeOpname = 'OPN-' . date('Ymd') . '-' . str_pad(StockOpname::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

        return view('stock-opname.create', compact('kodeOpname'));
    }

    /**
     * [ADMIN] Simpan sesi opname baru → auto-generate detail dari semua barang
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_opname'    => 'required|string|max:50|unique:stock_opnames,kode_opname',
            'nama_opname'    => 'required|string|max:150',
            'tanggal_opname' => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $opname = StockOpname::create([
                'kode_opname'    => $request->kode_opname,
                'nama_opname'    => $request->nama_opname,
                'tanggal_opname' => $request->tanggal_opname,
                'keterangan'     => $request->keterangan,
                'status'         => 'draft',
                'dibuat_oleh'    => Auth::id(),
            ]);

            // Auto-generate baris detail dari semua barang yang ada
            // stok_fisik masih NULL, menunggu diisi oleh Petugas
            foreach (Barang::all() as $barang) {
                $opname->details()->create([
                    'barang_id'   => $barang->id,
                    'stok_sistem' => $barang->jumlah,
                    'stok_fisik'  => null,
                    'selisih'     => null,
                    'keterangan'  => null,
                ]);
            }
        });

        return redirect()->route('stock-opname.index')
            ->with('success', 'Sesi Stock Opname berhasil dibuat. Petugas dapat mengisi stok fisik sekarang.');
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['dibuatOleh', 'details.barang.kategori', 'details.barang.lokasi']);

        return view('stock-opname.show', compact('stockOpname'));
    }

    /**
     * [PETUGAS] Form isi stok fisik pada sesi opname yang sudah dibuat Admin
     */
    public function isi(StockOpname $stockOpname)
    {
        if ($stockOpname->status === 'selesai') {
            return redirect()->route('stock-opname.show', $stockOpname)
                ->with('error', 'Stock Opname ini sudah selesai, tidak bisa diubah.');
        }

        $stockOpname->load(['details.barang.kategori', 'details.barang.lokasi']);

        return view('stock-opname.isi', compact('stockOpname'));
    }

    /**
     * [PETUGAS] Simpan hasil input stok fisik
     */
    public function simpanIsi(Request $request, StockOpname $stockOpname)
    {
        if ($stockOpname->status === 'selesai') {
            return redirect()->route('stock-opname.show', $stockOpname)
                ->with('error', 'Stock Opname ini sudah selesai, tidak bisa diubah.');
        }

        $request->validate([
            'stok_fisik'   => 'required|array',
            'stok_fisik.*' => 'required|integer|min:0',
            'ket_detail'   => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $stockOpname) {
            foreach ($stockOpname->details as $detail) {
                $stokFisik = (int) ($request->stok_fisik[$detail->barang_id] ?? $detail->stok_sistem);
                $detail->update([
                    'stok_fisik' => $stokFisik,
                    'selisih'    => $stokFisik - $detail->stok_sistem,
                    'keterangan' => $request->ket_detail[$detail->barang_id] ?? null,
                ]);
            }
        });

        return redirect()->route('stock-opname.show', $stockOpname)
            ->with('success', 'Hasil pengecekan fisik berhasil disimpan. Menunggu persetujuan Admin.');
    }

    /**
     * [ADMIN] Setujui & update stok barang di database
     */
    public function selesai(StockOpname $stockOpname)
    {
        if ($stockOpname->status === 'selesai') {
            return redirect()->route('stock-opname.show', $stockOpname)
                ->with('error', 'Stock Opname sudah berstatus selesai.');
        }

        // Cek apakah petugas sudah mengisi stok fisik
        $belumDiisi = $stockOpname->details()->whereNull('stok_fisik')->count();
        if ($belumDiisi > 0) {
            return redirect()->route('stock-opname.show', $stockOpname)
                ->with('error', 'Petugas belum mengisi stok fisik. Tidak bisa diselesaikan.');
        }

        DB::transaction(function () use ($stockOpname) {
            foreach ($stockOpname->details as $detail) {
                $detail->barang->update(['jumlah' => $detail->stok_fisik]);
            }

            $stockOpname->update(['status' => 'selesai']);
        });

        activity()
            ->causedBy(Auth::user())
            ->withProperties(['kode' => $stockOpname->kode_opname])
            ->log('Menyelesaikan Stock Opname: ' . $stockOpname->nama_opname);

        return redirect()->route('stock-opname.show', $stockOpname)
            ->with('success', 'Stock Opname diselesaikan. Stok barang telah diperbarui.');
    }

    public function destroy(StockOpname $stockOpname)
    {
        if ($stockOpname->status === 'selesai') {
            return redirect()->route('stock-opname.index')
                ->with('error', 'Stock Opname yang sudah selesai tidak dapat dihapus.');
        }

        $stockOpname->delete();

        return redirect()->route('stock-opname.index')
            ->with('success', 'Stock Opname berhasil dihapus.');
    }
}
