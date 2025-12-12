<?php

namespace App\Http\Controllers;

use App\Models\ChecklistDefinition;
use Illuminate\Http\Request;
use App\Models\Sarpras;

class ChecklistDefinitionController extends Controller
{
    /**
     * Tampilkan Daftar Pertanyaan
     */
    public function index(Request $request)
    {
        // Filter berdasarkan Tipe (jika ada)
        $tipe = $request->input('tipe');

        $query = ChecklistDefinition::query();

        if ($tipe) {
            $query->where('tipe_sarpras', $tipe);
        }

        $definitions = $query->orderBy('tipe_sarpras')
            ->orderBy('frekuensi')
            ->get();

        // --- PERUBAHAN DISINI ---
        // Ambil list unik tipe sarpras DARI TABEL SARPRAS (Master Aset)
        // Agar pilihannya sesuai dengan aset yang nyata ada di lapangan.
        $allTypes = Sarpras::select('tipe_sarpras')
            ->whereNotNull('tipe_sarpras')
            ->where('tipe_sarpras', '!=', '')
            ->distinct()
            ->orderBy('tipe_sarpras')
            ->pluck('tipe_sarpras');

        return view('master-checklist.index', compact('definitions', 'allTypes', 'tipe'));
    }

    /**
     * Simpan Pertanyaan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipe_sarpras' => 'required|string',
            'deskripsi'    => 'required|string',
            'frekuensi'    => 'required|in:Harian,Mingguan,Bulanan',
            'unit'         => 'nullable|string',
        ]);

        // Cek checkbox 'requires_input' (biasanya dikirim 'on' atau null)
        $butuhInput = $request->has('requires_input') ? true : false;

        ChecklistDefinition::create([
            'tipe_sarpras'   => $request->tipe_sarpras,
            'deskripsi'      => $request->deskripsi,
            'frekuensi'      => $request->frekuensi,
            'requires_input' => $butuhInput,
            'unit'           => $request->unit,
        ]);

        return redirect()->route('master-checklist.index')->with('success', 'Item checklist berhasil ditambahkan!');
    }

    /**
     * Hapus Pertanyaan
     */
    public function destroy($id)
    {
        ChecklistDefinition::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Item checklist berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tipe_sarpras' => 'required|string',
            'deskripsi'    => 'required|string',
            'frekuensi'    => 'required|in:Harian,Mingguan,Bulanan',
            'unit'         => 'nullable|string',
        ]);

        $item = ChecklistDefinition::findOrFail($id);

        // Cek checkbox (jika dicentang kirim 'on', jika tidak null)
        $butuhInput = $request->has('requires_input') ? true : false;

        $item->update([
            'tipe_sarpras'   => $request->tipe_sarpras,
            'deskripsi'      => $request->deskripsi,
            'frekuensi'      => $request->frekuensi,
            'requires_input' => $butuhInput,
            'unit'           => $request->unit,
        ]);

        return redirect()->back()->with('success', 'Item checklist berhasil diperbarui!');
    }

    
}
