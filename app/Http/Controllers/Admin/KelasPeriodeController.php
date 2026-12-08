<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\KelasPeriode;
use App\Models\Pengguna;
use App\Models\PeriodeSemester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasPeriodeController extends Controller
{
    public function index()
    {
        $kelasPeriode = KelasPeriode::with(['kelas', 'periodeSemester', 'waliKelas'])
            ->orderByDesc('id_periode_semester')
            ->orderBy('id_kelas')
            ->get();

        return view('admin.kelas-periode.index', compact('kelasPeriode'));
    }

    public function create()
    {
        $kelas = Kelas::where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $periodeSemester = PeriodeSemester::orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get();

        $waliKelas = Pengguna::where('role', 'Wali Kelas')
            ->where('status_pengguna', 'Aktif')
            ->orderBy('nama')
            ->get();

        $waliDipakaiPerPeriode = $this->waliDipakaiPerPeriode();

        return view('admin.kelas-periode.create', compact(
            'kelas',
            'periodeSemester',
            'waliKelas',
            'waliDipakaiPerPeriode'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_periode_semester' => ['required', 'exists:periode_semester,id_periode_semester'],
            'id_wali_kelas' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')->where(function ($query) {
                    $query->where('role', 'Wali Kelas')
                        ->where('status_pengguna', 'Aktif');
                }),
            ],
            'status_aktif' => ['required', Rule::in(['1', '0'])],
        ], [
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_periode_semester.required' => 'Periode semester wajib dipilih.',
            'id_wali_kelas.required' => 'Wali kelas wajib dipilih.',
            'id_wali_kelas.exists' => 'Wali kelas tidak valid atau tidak aktif.',
        ]);

        $sudahAdaKelas = KelasPeriode::where('id_kelas', $request->id_kelas)
            ->where('id_periode_semester', $request->id_periode_semester)
            ->exists();

        if ($sudahAdaKelas) {
            return back()
                ->withInput()
                ->withErrors(['id_kelas' => 'Kelas tersebut sudah dibuat pada periode semester yang dipilih.']);
        }

        $waliSudahDipakai = KelasPeriode::where('id_wali_kelas', $request->id_wali_kelas)
            ->where('id_periode_semester', $request->id_periode_semester)
            ->exists();

        if ($waliSudahDipakai) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_wali_kelas' => 'Wali kelas tersebut sudah memegang satu kelas pada periode semester ini. Pilih wali lain.',
                ]);
        }

        $kelas = Kelas::findOrFail($request->id_kelas);
        $periode = PeriodeSemester::findOrFail($request->id_periode_semester);

        $kodeKelasPeriode = $kelas->nama_kelas . '-' .
            str_replace('/', '', $periode->tahun_ajaran) . '-' .
            strtoupper($periode->semester);

        KelasPeriode::create([
            'id_kelas' => $request->id_kelas,
            'id_periode_semester' => $request->id_periode_semester,
            'id_wali_kelas' => $request->id_wali_kelas,
            'kode_kelas_periode' => $kodeKelasPeriode,
            'status_aktif' => $request->status_aktif,
            'status_siklus' => 'Aktif',
            'jenis_arsip' => null,
            'diarsipkan_pada' => null,
        ]);

        return redirect()
            ->route('admin.kelas-periode.index')
            ->with('success', 'Data kelas periode berhasil ditambahkan.');
    }

    public function edit(KelasPeriode $kelasPeriode)
    {
        if ($kelasPeriode->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.kelas-periode.index')
                ->withErrors([
                    'kelas_periode' => 'Kelas periode yang sudah menjadi arsip tidak dapat diedit. Data wali, siswa, rapor, IPFS, dan blockchain dipertahankan sebagai histori.',
                ]);
        }

        $kelas = Kelas::where('status_aktif', true)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $periodeSemester = PeriodeSemester::orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get();

        $waliKelas = Pengguna::where('role', 'Wali Kelas')
            ->where('status_pengguna', 'Aktif')
            ->orderBy('nama')
            ->get();

        $waliDipakaiPerPeriode = $this->waliDipakaiPerPeriode(
            $kelasPeriode->id_kelas_periode
        );

        return view('admin.kelas-periode.edit', compact(
            'kelasPeriode',
            'kelas',
            'periodeSemester',
            'waliKelas',
            'waliDipakaiPerPeriode'
        ));
    }

    public function update(Request $request, KelasPeriode $kelasPeriode)
    {
        if ($kelasPeriode->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.kelas-periode.index')
                ->withErrors([
                    'kelas_periode' => 'Kelas periode arsip tidak dapat diubah.',
                ]);
        }

        $request->validate([
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_periode_semester' => ['required', 'exists:periode_semester,id_periode_semester'],
            'id_wali_kelas' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')->where(function ($query) {
                    $query->where('role', 'Wali Kelas')
                        ->where('status_pengguna', 'Aktif');
                }),
            ],
            'status_aktif' => ['required', Rule::in(['1', '0'])],
        ], [
            'id_kelas.required' => 'Kelas wajib dipilih.',
            'id_periode_semester.required' => 'Periode semester wajib dipilih.',
            'id_wali_kelas.required' => 'Wali kelas wajib dipilih.',
            'id_wali_kelas.exists' => 'Wali kelas tidak valid atau tidak aktif.',
        ]);

        $sudahAdaKelas = KelasPeriode::where('id_kelas', $request->id_kelas)
            ->where('id_periode_semester', $request->id_periode_semester)
            ->where('id_kelas_periode', '!=', $kelasPeriode->id_kelas_periode)
            ->exists();

        if ($sudahAdaKelas) {
            return back()
                ->withInput()
                ->withErrors(['id_kelas' => 'Kelas tersebut sudah dibuat pada periode semester yang dipilih.']);
        }

        $waliSudahDipakai = KelasPeriode::where('id_wali_kelas', $request->id_wali_kelas)
            ->where('id_periode_semester', $request->id_periode_semester)
            ->where('id_kelas_periode', '!=', $kelasPeriode->id_kelas_periode)
            ->exists();

        if ($waliSudahDipakai) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_wali_kelas' => 'Wali kelas tersebut sudah memegang satu kelas pada periode semester ini. Pilih wali lain.',
                ]);
        }

        $kelas = Kelas::findOrFail($request->id_kelas);
        $periode = PeriodeSemester::findOrFail($request->id_periode_semester);

        $kodeKelasPeriode = $kelas->nama_kelas . '-' .
            str_replace('/', '', $periode->tahun_ajaran) . '-' .
            strtoupper($periode->semester);

        $kelasPeriode->update([
            'id_kelas' => $request->id_kelas,
            'id_periode_semester' => $request->id_periode_semester,
            'id_wali_kelas' => $request->id_wali_kelas,
            'kode_kelas_periode' => $kodeKelasPeriode,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.kelas-periode.index')
            ->with('success', 'Data kelas periode berhasil diperbarui.');
    }

    public function destroy(KelasPeriode $kelasPeriode)
    {
        if ($kelasPeriode->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.kelas-periode.index')
                ->withErrors([
                    'kelas_periode' => 'Kelas periode arsip tidak boleh dihapus karena menjadi bagian dari histori akademik dan bukti blockchain.',
                ]);
        }

        $kelasPeriode->delete();

        return redirect()
            ->route('admin.kelas-periode.index')
            ->with('success', 'Data kelas periode berhasil dihapus.');
    }

    private function waliDipakaiPerPeriode(?int $kecualiKelasPeriode = null): array
    {
        return KelasPeriode::query()
            ->when(
                $kecualiKelasPeriode,
                fn ($query) => $query->where(
                    'id_kelas_periode',
                    '!=',
                    $kecualiKelasPeriode
                )
            )
            ->get(['id_periode_semester', 'id_wali_kelas'])
            ->groupBy('id_periode_semester')
            ->map(function ($items) {
                return $items
                    ->pluck('id_wali_kelas')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->all();
            })
            ->all();
    }
}
