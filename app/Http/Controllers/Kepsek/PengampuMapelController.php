<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\KelasPeriode;
use App\Models\MataPelajaran;
use App\Models\PengampuMapel;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PengampuMapelController extends Controller
{
    private const STATUS_REKAP_MENGUNCI_PENUGASAN = [
        'Menunggu Verifikasi Kurikulum',
        'Diverifikasi Kurikulum',
        'Divalidasi Kepala Sekolah',
        'Siap Upload Blockchain',
        'Tercatat di Blockchain',
    ];
    public function index()
    {
        $pengampuMapel = PengampuMapel::with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'kelasPeriode.rekapKelas',
                'mataPelajaran',
                'guru',
                'ditetapkanOleh',
            ])
            ->orderByDesc('id_pengampu_mapel')
            ->get();

        return view('kepsek.pengampu-mapel.index', compact('pengampuMapel'));
    }

    public function create()
    {
        $kelasPeriode = KelasPeriode::with(['kelas', 'periodeSemester', 'rekapKelas'])
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->whereDoesntHave('rekapKelas', function ($query) {
                $query->whereIn('status_rekap', self::STATUS_REKAP_MENGUNCI_PENUGASAN);
            })
            ->get();

        $mataPelajaran = MataPelajaran::where('status_aktif', true)
            ->orderBy('nama_mata_pelajaran')
            ->get();

        $guru = Pengguna::where('role', 'Guru Mata Pelajaran')
            ->where('status_pengguna', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('kepsek.pengampu-mapel.create', compact(
            'kelasPeriode',
            'mataPelajaran',
            'guru'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kelas_periode' => ['required', 'exists:kelas_periode,id_kelas_periode'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id_mata_pelajaran'],
            'id_guru' => ['required', 'exists:pengguna,id_pengguna'],
            'status_aktif' => ['required', Rule::in(['1', '0'])],
        ], [
            'id_kelas_periode.required' => 'Kelas periode wajib dipilih.',
            'id_mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'id_guru.required' => 'Guru pengampu wajib dipilih.',
        ]);

        $sudahAda = PengampuMapel::where('id_kelas_periode', $request->id_kelas_periode)
            ->where('id_mata_pelajaran', $request->id_mata_pelajaran)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_mata_pelajaran' => 'Mata pelajaran tersebut sudah memiliki guru pengampu pada kelas periode ini.'
                ]);
        }

        $kelasPeriode = KelasPeriode::with(['kelas', 'periodeSemester', 'rekapKelas'])
            ->findOrFail($request->id_kelas_periode);

        if ($this->kelasSudahMasukProsesAkademik($kelasPeriode)) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Penugasan baru tidak dapat ditambahkan karena nilai kelas sudah dikirim/masuk proses verifikasi akademik.',
                ]);
        }

        if (!$kelasPeriode->status_aktif || $kelasPeriode->sudahDiarsipkan()) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Kelas periode tidak aktif atau sudah menjadi arsip.',
                ]);
        }

        $mataPelajaran = MataPelajaran::findOrFail($request->id_mata_pelajaran);

        $kodeKelasMapel =
            $mataPelajaran->kode_mapel . '-' .
            $kelasPeriode->kelas->nama_kelas . '-' .
            str_replace('/', '', $kelasPeriode->periodeSemester->tahun_ajaran) . '-' .
            strtoupper($kelasPeriode->periodeSemester->semester);

        PengampuMapel::create([
            'kode_kelas_mapel' => $kodeKelasMapel,
            'id_kelas_periode' => $request->id_kelas_periode,
            'id_mata_pelajaran' => $request->id_mata_pelajaran,
            'id_guru' => $request->id_guru,
            'ditetapkan_oleh' => Auth::id(),
            'ditetapkan_pada' => now(),
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('kepsek.pengampu-mapel.index')
            ->with('success', 'Data guru pengampu berhasil ditambahkan.');
    }

    public function edit(PengampuMapel $pengampuMapel)
    {
        $pengampuMapel->load('kelasPeriode.rekapKelas');

        if ($this->penugasanTerkunci($pengampuMapel)) {
            return redirect()
                ->route('kepsek.pengampu-mapel.index')
                ->withErrors([
                    'pengampu_mapel' => 'Penugasan sudah terkunci karena nilai telah dikirim atau kelas sudah masuk proses akademik. Guru/mapel/kelas tidak dapat diubah.',
                ]);
        }

        $kelasPeriode = KelasPeriode::with(['kelas', 'periodeSemester', 'rekapKelas'])
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->whereDoesntHave('rekapKelas', function ($query) {
                $query->whereIn('status_rekap', self::STATUS_REKAP_MENGUNCI_PENUGASAN);
            })
            ->get();

        $mataPelajaran = MataPelajaran::where('status_aktif', true)
            ->orderBy('nama_mata_pelajaran')
            ->get();

        $guru = Pengguna::where('role', 'Guru Mata Pelajaran')
            ->where('status_pengguna', 'Aktif')
            ->orderBy('nama')
            ->get();

        return view('kepsek.pengampu-mapel.edit', compact(
            'pengampuMapel',
            'kelasPeriode',
            'mataPelajaran',
            'guru'
        ));
    }

    public function update(Request $request, PengampuMapel $pengampuMapel)
    {
        $pengampuMapel->load('kelasPeriode.rekapKelas');

        if ($this->penugasanTerkunci($pengampuMapel)) {
            return redirect()
                ->route('kepsek.pengampu-mapel.index')
                ->withErrors([
                    'pengampu_mapel' => 'Penugasan sudah terkunci karena nilai telah dikirim atau kelas sudah masuk proses akademik. Penugasan tidak dapat diubah.',
                ]);
        }

        $request->validate([
            'id_kelas_periode' => ['required', 'exists:kelas_periode,id_kelas_periode'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id_mata_pelajaran'],
            'id_guru' => ['required', 'exists:pengguna,id_pengguna'],
            'status_aktif' => ['required', Rule::in(['1', '0'])],
        ], [
            'id_kelas_periode.required' => 'Kelas periode wajib dipilih.',
            'id_mata_pelajaran.required' => 'Mata pelajaran wajib dipilih.',
            'id_guru.required' => 'Guru pengampu wajib dipilih.',
        ]);

        $sudahAda = PengampuMapel::where('id_kelas_periode', $request->id_kelas_periode)
            ->where('id_mata_pelajaran', $request->id_mata_pelajaran)
            ->where('id_pengampu_mapel', '!=', $pengampuMapel->id_pengampu_mapel)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_mata_pelajaran' => 'Mata pelajaran tersebut sudah memiliki guru pengampu pada kelas periode ini.'
                ]);
        }

        $kelasPeriode = KelasPeriode::with(['kelas', 'periodeSemester', 'rekapKelas'])
            ->findOrFail($request->id_kelas_periode);

        if ($this->kelasSudahMasukProsesAkademik($kelasPeriode)) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Kelas tujuan sudah masuk proses verifikasi akademik sehingga penugasan tidak dapat dipindahkan ke kelas tersebut.',
                ]);
        }

        if (!$kelasPeriode->status_aktif || $kelasPeriode->sudahDiarsipkan()) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Kelas periode tidak aktif atau sudah menjadi arsip.',
                ]);
        }

        $mataPelajaran = MataPelajaran::findOrFail($request->id_mata_pelajaran);

        $kodeKelasMapel =
            $mataPelajaran->kode_mapel . '-' .
            $kelasPeriode->kelas->nama_kelas . '-' .
            str_replace('/', '', $kelasPeriode->periodeSemester->tahun_ajaran) . '-' .
            strtoupper($kelasPeriode->periodeSemester->semester);

        $pengampuMapel->update([
            'kode_kelas_mapel' => $kodeKelasMapel,
            'id_kelas_periode' => $request->id_kelas_periode,
            'id_mata_pelajaran' => $request->id_mata_pelajaran,
            'id_guru' => $request->id_guru,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('kepsek.pengampu-mapel.index')
            ->with('success', 'Data guru pengampu berhasil diperbarui.');
    }

    public function destroy(PengampuMapel $pengampuMapel)
    {
        $pengampuMapel->load('kelasPeriode.rekapKelas');

        if ($this->penugasanTerkunci($pengampuMapel)) {
            return redirect()
                ->route('kepsek.pengampu-mapel.index')
                ->withErrors([
                    'pengampu_mapel' => 'Penugasan sudah terkunci karena nilai telah dikirim atau kelas sudah masuk proses akademik. Penugasan tidak dapat dihapus.',
                ]);
        }

        $pengampuMapel->delete();

        return redirect()
            ->route('kepsek.pengampu-mapel.index')
            ->with('success', 'Data guru pengampu berhasil dihapus.');
    }

    private function penugasanTerkunci(PengampuMapel $pengampuMapel): bool
    {
        $pengampuMapel->loadMissing('kelasPeriode.rekapKelas');

        if ($pengampuMapel->kelasPeriode?->sudahDiarsipkan()) {
            return true;
        }

        if ($pengampuMapel->nilaiSudahDikirim()) {
            return true;
        }

        return $this->kelasSudahMasukProsesAkademik($pengampuMapel->kelasPeriode);
    }

    private function kelasSudahMasukProsesAkademik(?KelasPeriode $kelasPeriode): bool
    {
        if (!$kelasPeriode) {
            return false;
        }

        if ($kelasPeriode->sudahDiarsipkan()) {
            return true;
        }

        $statusRekap = $kelasPeriode->rekapKelas?->status_rekap;

        return in_array($statusRekap, self::STATUS_REKAP_MENGUNCI_PENUGASAN, true);
    }
}