<?php

namespace App\Http\Controllers;

use App\Models\Sarpras;
use Illuminate\Http\Request;

class SarprasController extends Controller
{
    /**
     * 1. MENAMPILKAN DAFTAR SARPRAS
     */
    public function index(Request $request)
    {
        // Fitur Pencarian Sederhana
        $query = Sarpras::query();

        if ($request->has('search')) {
            $query->where('nama_aset', 'like', '%' . $request->search . '%')
                ->orWhere('kode_qr', 'like', '%' . $request->search . '%');
        }

        $items = $query->latest()->paginate(10);

        return view('sarpras.index', compact('items'));
    }

    /**
     * 2. FORM TAMBAH BARANG
     */
    public function create()
    {
        return view('sarpras.create');
    }

    /**
     * 3. SIMPAN BARANG BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_qr'      => 'required|unique:sarpras,kode_qr|max:50',
            'nama_aset'    => 'required|string|max:255',
            'lokasi'       => 'required|string|max:255',
            'tipe_sarpras' => 'required|string|max:100',
            // Koordinat boleh nullable, default 0
            'koordinat_x'  => 'nullable|numeric',
            'koordinat_y'  => 'nullable|numeric',
        ]);

        Sarpras::create($request->all());

        return redirect()->route('sarpras.index')
            ->with('success', 'Aset Sarpras & Lokasi Peta Berhasil Disimpan!');
    }

    /**
     * 4. FORM EDIT BARANG
     */
    public function edit($id)
    {
        $item = Sarpras::findOrFail($id);
        return view('sarpras.edit', compact('item')); // Kita butuh buat view ini nanti
    }

    /**
     * 5. UPDATE BARANG
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_aset'    => 'required|string|max:255',
            'tipe_sarpras' => 'required',
            'lokasi'       => 'required|string|max:255',
            // Pastikan koordinat divalidasi (boleh nullable jika tidak wajib)
            'koordinat_x'  => 'nullable|numeric',
            'koordinat_y'  => 'nullable|numeric',
        ]);

        // 2. Cari Data Lama
        $sarpras = Sarpras::findOrFail($id);

        // 3. Update Data
        $sarpras->update([
            'nama_aset'    => $request->nama_aset,
            'tipe_sarpras' => $request->tipe_sarpras,
            'lokasi'       => $request->lokasi,

            // PENTING: Tambahkan 2 baris ini agar posisi map tersimpan!
            'koordinat_x'  => $request->koordinat_x,
            'koordinat_y'  => $request->koordinat_y,
        ]);

        return redirect()->route('sarpras.index')
            ->with('success', 'Data aset dan lokasi peta berhasil diperbarui!');
    }

    /**
     * 6. HAPUS BARANG
     */
    public function destroy($id)
    {
        $item = Sarpras::findOrFail($id);
        $item->delete();

        return redirect()->route('sarpras.index')
            ->with('success', 'Aset Sarpras Berhasil Dihapus!');
    }

    /**
     * FITUR CETAK LABEL QR CODE
     */
    public function print($id)
    {
        $item = Sarpras::findOrFail($id);

        // Kita return view khusus yang isinya cuma Label QR
        return view('sarpras.print', compact('item'));
    }
}
