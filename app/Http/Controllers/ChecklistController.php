<?php

namespace App\Http\Controllers;

use App\Models\Sarpras;
use App\Models\Checklist;
use App\Models\ChecklistDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChecklistController extends Controller
{
    /**
     * 1. Halaman Scanner
     */
    public function scan()
    {
        return view('checklist.scan');
    }

    /**
     * 2. Form Checklist
     */
    public function form(Request $request)
    {
        $qrCode = $request->query('code');
        $jenisCek = $request->query('jenis_cek', 'Harian');

        $item = Sarpras::where('kode_qr', $qrCode)->firstOrFail();

        // --- LOGIKA BARU: AMBIL DARI DATABASE ---

        // Tentukan frekuensi apa saja yang diambil
        // Jika Bulanan, ambil: Harian + Mingguan + Bulanan
        $frekuensiDiambil = ['Harian'];

        if ($jenisCek == 'Mingguan') {
            $frekuensiDiambil = ['Harian', 'Mingguan'];
        } elseif ($jenisCek == 'Bulanan') {
            $frekuensiDiambil = ['Harian', 'Mingguan', 'Bulanan'];
        }

        // Ambil definisi checklist sesuai Tipe Aset & Frekuensi
        $checklistDefinitions = \App\Models\ChecklistDefinition::where('tipe_sarpras', $item->tipe_sarpras)
            ->whereIn('frekuensi', $frekuensiDiambil)
            ->get();

        return view('checklist.form', compact('item', 'jenisCek', 'checklistDefinitions'));
    }

    /**
     * 3. Proses Simpan Data (UPDATED)
     */
    public function store(Request $request)
    {
        // A. Validasi Input
        $request->validate([
            'sarpras_id'    => 'required|exists:sarpras,id',
            // Sesuaikan dengan opsi di view (Harian/Mingguan/Bulanan)
            'jenis_cek'     => 'required|in:Harian,Mingguan,Bulanan',
            'foto_bukti'    => 'required|image|max:5120',

            // Validasi Array Items
            'items'         => 'required|array',
            'items.*.name'  => 'required|string',
            // Update validasi status sesuai opsi baru (Teks)
            'items.*.status' => 'required|in:Baik,Cukup,Kurang,Tidak Ada',
            // Validasi opsional untuk data angka (RPM/Volt)
            'items.*.value_data' => 'nullable|numeric',
        ]);

        // B. Upload Foto
        $path = $request->file('foto_bukti')->store('bukti-cek', 'public');

        // C. Simpan Header
        $checklist = Checklist::create([
            'sarpras_id'      => $request->sarpras_id,
            'pegawai_id'      => Auth::id(),
            'jenis_cek'       => $request->jenis_cek,
            'tanggal_cek'     => now(),
            'keterangan_umum' => $request->keterangan_umum,
            'foto_bukti'      => $path,
        ]);

        // D. Simpan Detail (Looping & Merging Data)
        foreach ($request->items as $detail) {

            $finalItemName = $detail['name'];

            // LOGIKA TAMBAHAN:
            // Cek apakah ada input angka (value_data) dari form?
            // Jika ada, kita tempelkan ke nama item agar tersimpan di database.
            // Contoh hasil di DB: "Catat putaran motor (rpm) (Hasil: 1500)"
            if (isset($detail['value_data']) && $detail['value_data'] !== null) {
                $finalItemName .= " (Hasil: " . $detail['value_data'] . ")";
            }

            ChecklistDetail::create([
                'checklist_id' => $checklist->id,
                'item_name'    => $finalItemName,
                'status_code'  => $detail['status'], // Sekarang menyimpan 'Baik', 'Kurang', dll
            ]);
        }

        return redirect()->route('checklist.menu')->with('success', 'Laporan Checklist Berhasil Disimpan!');
    }

    /**
     * 4. Menu Utama Checklist
     */
    public function index()
    {
        return view('checklist.menu');
    }

    /**
     * 5. Halaman Pilih Frekuensi
     */
    public function frequency(Request $request)
    {
        $code = $request->query('code');
        $item = Sarpras::where('kode_qr', $code)->firstOrFail();
        return view('checklist.frequency', compact('item'));
    }

    public function edit($id)
    {
        // Ambil data checklist beserta detailnya
        $checklist = Checklist::with(['details', 'sarpras'])->findOrFail($id);

        // Opsi Status
        $options = ['Baik', 'Cukup', 'Kurang', 'Tidak Ada'];

        return view('checklist.edit', compact('checklist', 'options'));
    }

    public function update(Request $request, $id)
    {
        $checklist = Checklist::findOrFail($id);

        // 1. Update Header (Keterangan Umum)
        $checklist->update([
            'keterangan_umum' => $request->keterangan_umum,
        ]);

        // 2. Update Foto (Jika ada upload baru)
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama
            if ($checklist->foto_bukti && \Illuminate\Support\Facades\Storage::exists('public/' . $checklist->foto_bukti)) {
                \Illuminate\Support\Facades\Storage::delete('public/' . $checklist->foto_bukti);
            }
            // Upload baru
            $path = $request->file('foto_bukti')->store('bukti-cek', 'public');
            $checklist->update(['foto_bukti' => $path]);
        }

        // 3. Update Detail Item
        if ($request->has('details')) {
            foreach ($request->details as $detailId => $data) {
                // Cari detail berdasarkan ID dan update statusnya
                $detail = \App\Models\ChecklistDetail::find($detailId);
                if ($detail) {
                    $detail->update([
                        'status_code' => $data['status']
                    ]);
                }
            }
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan checklist berhasil diperbarui.');
    }

    /**
     * Hapus Laporan
     */
    public function destroy($id)
    {
        $checklist = Checklist::findOrFail($id);

        // 1. Hapus Foto dari Storage
        if ($checklist->foto_bukti && \Illuminate\Support\Facades\Storage::exists('public/' . $checklist->foto_bukti)) {
            \Illuminate\Support\Facades\Storage::delete('public/' . $checklist->foto_bukti);
        }

        // 2. Hapus Data (Detail akan terhapus otomatis jika onCascadeDelete di database, 
        // jika tidak, hapus manual: $checklist->details()->delete(); )
        $checklist->details()->delete(); // Hapus detail dulu
        $checklist->delete(); // Hapus header

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }
}
