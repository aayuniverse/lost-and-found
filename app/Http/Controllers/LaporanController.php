<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    /**
     * Menyimpan laporan barang hilang.
     */
    public function simpanHilang(Request $request)
    {
        return $this->simpan($request, 'Hilang');
    }

    /**
     * Menyimpan laporan barang ditemukan.
     */
    public function simpanDitemukan(Request $request)
    {
        return $this->simpan($request, 'Ditemukan');
    }

    /**
     * Proses penyimpanan laporan.
     */
    private function simpan(Request $request, string $jenis)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required|string|max:255',
            'warna_barang'  => 'nullable|string|max:100',
            'nama_pelapor'  => 'required|string|max:255',
            'whatsapp'      => 'required|string|max:30',
            'email'         => 'nullable|email|max:255',
            'lokasi'        => 'required|string|max:255',
            'tanggal'        => 'required|integer|min:1|max:31',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun'          => 'required|integer|min:2000|max:2100',
            'waktu'          => 'nullable|string|max:50',
            'deskripsi'      => 'required|string',
            'foto'           => 'nullable|image|max:5120',
        ]);

        // Membentuk tanggal kejadian.
        $tanggal = sprintf(
            '%04d-%02d-%02d',
            $validated['tahun'],
            $validated['bulan'],
            $validated['tanggal']
        );

        // Memastikan tanggal benar-benar valid.
        if (!checkdate(
            (int) $validated['bulan'],
            (int) $validated['tanggal'],
            (int) $validated['tahun']
        )) {
            return back()
                ->withErrors([
                    'tanggal' => 'Tanggal kejadian yang dipilih tidak valid.',
                ])
                ->withInput();
        }

        $fotoPath = null;

        try {
            DB::transaction(function () use (
                $validated,
                $jenis,
                $tanggal,
                $request,
                &$fotoPath
            ) {
                // Membuat data laporan.
                $laporan = Laporan::create([
                    'id_user'           => $request->user()->id,
                    'jenis_laporan'     => $jenis,
                    'nama_barang'       => $validated['nama_barang'],
                    'warna_barang'      => $validated['warna_barang'] ?? null,
                    'nama_pelapor'      => $validated['nama_pelapor'],
                    'kontak'            => $validated['whatsapp'],
                    'lokasi_kejadian'  => $validated['lokasi'],
                    'tanggal_kejadian' => $tanggal,
                    'waktu_kejadian'   => $validated['waktu'] ?? null,
                    'deskripsi'          => $validated['deskripsi'],
                    'status'             => 'Menunggu Verifikasi',
                ]);

                // Menyimpan foto jika pengguna mengunggah foto.
                if ($request->hasFile('foto')) {
                    $fotoPath = $request->file('foto')
                        ->store('foto-laporan', 'public');

                    $laporan->foto()->create([
                        'url_foto' => $fotoPath,
                    ]);
                }
            });

            // Notifikasi berhasil.
            $pesan = $jenis === 'Hilang'
                ? 'Laporan barang hilang berhasil dikirim! Laporan menunggu verifikasi Tata Usaha.'
                : 'Laporan barang ditemukan berhasil dikirim! Laporan menunggu verifikasi Tata Usaha.';

            return back()->with('laporan_berhasil', $pesan);

        } catch (\Throwable $e) {
            // Menghapus foto jika proses penyimpanan gagal.
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            report($e);

            return back()
                ->with(
                    'error',
                    'Laporan gagal dikirim. Silakan periksa kembali data Anda dan coba lagi.'
                )
                ->withInput();
        }
    }

        /**
     * Halaman daftar verifikasi laporan oleh Tata Usaha.
     */
    public function verifikasi(Request $request)
    {
        $tab = $request->query('tab', 'semua');

        $statusTab = [
            'menunggu'  => 'Menunggu Verifikasi',
            'disetujui' => 'Dipublikasikan',
            'ditolak'   => 'Ditolak',
            'selesai'   => 'Selesai',
        ];

        $query = Laporan::with('foto')->latest();

        if (array_key_exists($tab, $statusTab)) {
            $query->where('status', $statusTab[$tab]);
        } else {
            $tab = 'semua';
        }

        $laporan = $query->paginate(6)->withQueryString();

        return view('verifikasi', compact('laporan', 'tab'));
    }

    /**
     * Halaman detail laporan untuk proses verifikasi Tata Usaha.
     */
    public function detailVerifikasi($id)
    {
        $laporan = Laporan::with(['foto', 'pelapor'])->findOrFail($id);

        return view('verifikasi-detail', compact('laporan'));
    }

    /**
     * Halaman detail laporan (publik, hanya yang sudah dipublikasikan).
     */
    public function show($id)
    {
    $laporan = Laporan::with('foto')
        ->whereIn('status', ['Dipublikasikan', 'Selesai'])
        ->findOrFail($id);

    return view('barang-detail', compact('laporan'));
    }
    /**
     * Menyetujui laporan oleh Tata Usaha.
     */
    public function setujui($id)
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->status !== 'Menunggu Verifikasi') {
            return back()->with(
                'error',
                'Laporan ini sudah diproses sebelumnya.'
            );
        }

        $laporan->update([
            'status' => 'Dipublikasikan',
            'alasan_penolakan' => null,
        ]);

        return back()->with(
            'success',
            'Laporan berhasil disetujui dan dipublikasikan.'
        );
    }

    /**
     * Menolak laporan oleh Tata Usaha.
     */
    public function tolak(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ]);

        $laporan = Laporan::findOrFail($id);

        if ($laporan->status !== 'Menunggu Verifikasi') {
            return back()->with(
                'error',
                'Laporan ini sudah diproses sebelumnya.'
            );
        }

        $laporan->update([
            'status' => 'Ditolak',
            'alasan_penolakan' => $validated['alasan_penolakan'],
        ]);

        return back()->with(
            'success',
            'Laporan berhasil ditolak.'
        );
    }

    /**
     * Menandai laporan sebagai selesai oleh Tata Usaha.
     */
    public function selesai($id)
    {
        $laporan = Laporan::findOrFail($id);

        if ($laporan->status !== 'Dipublikasikan') {
            return back()->with(
                'error',
                'Hanya laporan yang sudah dipublikasikan yang dapat diselesaikan.'
            );
        }

        $laporan->update([
            'status' => 'Selesai',
        ]);

        return back()->with(
            'success',
            'Laporan berhasil diselesaikan.'
        );
    }
}