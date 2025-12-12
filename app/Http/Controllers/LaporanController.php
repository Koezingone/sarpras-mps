<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * DASHBOARD LAPORAN (Halaman Depan)
     */
    public function index()
    {
        return view('laporan.index');
    }

    /**
     * 1. LAPORAN HARIAN
     */
    public function harian(Request $request)
    {
        $date = $request->tanggal ?? date('Y-m-d');

        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereDate('created_at', $date)
            ->latest()
            ->get();

        $formattedDate = Carbon::parse($date)->translatedFormat('d F Y');
        $title = "Laporan Harian ($formattedDate)";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 2. LAPORAN MINGGUAN
     */
    public function mingguan()
    {
        Carbon::setLocale('id');
        $now = Carbon::now();
        $start = $now->copy()->startOfWeek();
        $end   = $now->copy()->endOfWeek();

        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->get();

        $title = "Laporan Mingguan (" . $start->format('d M') . " - " . $end->format('d M Y') . ")";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 3. LAPORAN BULANAN
     */
    public function bulanan(Request $request)
    {
        Carbon::setLocale('id');
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $namaBulan = Carbon::createFromDate(null, $bulan)->translatedFormat('F');
        $title = "Laporan Bulanan ($namaBulan $tahun)";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 4. LAPORAN SEMESTER
     */
    public function semester()
    {
        $month = date('n');
        $year = date('Y');

        if ($month <= 6) {
            $sem = 1;
            $start = 1;
            $end = 6;
        } else {
            $sem = 2;
            $start = 7;
            $end = 12;
        }

        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', '>=', $start)
            ->whereMonth('created_at', '<=', $end)
            ->latest()
            ->get();

        $title = "Laporan Semester $sem ($year)";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 5. LAPORAN TAHUNAN
     */
    public function tahunan(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereYear('created_at', $tahun)
            ->latest()
            ->get();

        $title = "Laporan Tahun $tahun";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 6. LAPORAN RUSAK (ADA TEMUAN)
     */
    public function rusak()
    {
        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->whereNotNull('keterangan_umum')
            ->where('keterangan_umum', '!=', '')
            ->latest()
            ->get();

        $title = "Laporan Aset Rusak / Ada Temuan";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 7. LAPORAN BAGUS (NORMAL)
     */
    public function bagus()
    {
        $checklists = Checklist::with(['sarpras', 'pegawai'])
            ->where(function ($query) {
                $query->whereNull('keterangan_umum')
                    ->orWhere('keterangan_umum', '');
            })
            ->latest()
            ->get();

        $title = "Laporan Aset Kondisi Baik";

        return view('laporan.result', compact('checklists', 'title'));
    }

    /**
     * 8. CETAK PDF (GENERIC)
     * Bisa menangani request cetak dari halaman mana saja
     */
    public function pdf(Request $request)
    {
        $query = Checklist::with(['sarpras', 'pegawai']);
        $periodeLabel = "Semua Data";

        // Logic Filter PDF (Sesuai parameter yang dikirim)
        if ($request->has('start_date') && $request->has('end_date')) {
            $start = Carbon::parse($request->start_date);
            $end   = Carbon::parse($request->end_date);
            $query->whereBetween('created_at', [$start, $end]);
            $periodeLabel = "Periode: " . $start->format('d/m/Y') . " - " . $end->format('d/m/Y');
        } elseif ($request->has('bulan') && $request->has('tahun')) {
            $query->whereMonth('created_at', $request->bulan)
                ->whereYear('created_at', $request->tahun);
            $namaBulan = Carbon::createFromDate(null, $request->bulan)->format('F');
            $periodeLabel = "Bulan: $namaBulan " . $request->tahun;
        } elseif ($request->has('tahun')) {
            $query->whereYear('created_at', $request->tahun);
            $periodeLabel = "Tahun: " . $request->tahun;
        } elseif ($request->has('kondisi')) {
            if ($request->kondisi == 'rusak') {
                $query->whereNotNull('keterangan_umum')->where('keterangan_umum', '!=', '');
                $periodeLabel = "Kondisi: Rusak / Ada Temuan";
            } elseif ($request->kondisi == 'bagus') {
                $query->whereNull('keterangan_umum')->orWhere('keterangan_umum', '');
                $periodeLabel = "Kondisi: Baik";
            }
        }

        $laporan = $query->latest()->get();

        // Load View PDF (Pastikan Anda sudah punya file view 'laporan.pdf')
        $pdf = Pdf::loadView('laporan.pdf', compact('laporan', 'periodeLabel'));
        return $pdf->download('Laporan-Sarpras-' . time() . '.pdf');
    }
}
