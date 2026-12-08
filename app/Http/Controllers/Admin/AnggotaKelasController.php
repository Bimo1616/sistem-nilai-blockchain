<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaKelasController extends Controller
{
    public function index()
    {
        $anggotaKelas = AnggotaKelas::with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'siswa',
            ])
            ->orderByDesc('id_kelas_periode')
            ->get();

        return view('admin.anggota-kelas.index', compact('anggotaKelas'));
    }

    public function create()
    {
        $kelasPeriode = KelasPeriode::with([
                'kelas',
                'periodeSemester',
            ])
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->orderByDesc('id_kelas_periode')
            ->get();

        $siswa = Pengguna::where('role', 'Siswa')
            ->where('status_pengguna', 'Aktif')
            ->where(function ($query) {
                $query->whereNull('status_akademik')
                    ->orWhere('status_akademik', 'Aktif');
            })
            ->orderBy('nama')
            ->get();

        $anggotaTerdaftarPerKelas = AnggotaKelas::query()
            ->whereIn(
                'id_kelas_periode',
                $kelasPeriode->pluck('id_kelas_periode')
            )
            ->get(['id_kelas_periode', 'id_siswa'])
            ->groupBy('id_kelas_periode')
            ->map(function ($anggota) {
                return $anggota
                    ->pluck('id_siswa')
                    ->map(fn ($idSiswa) => (int) $idSiswa)
                    ->values()
                    ->all();
            })
            ->all();

        return view('admin.anggota-kelas.create', compact(
            'kelasPeriode',
            'siswa',
            'anggotaTerdaftarPerKelas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kelas_periode' => [
                'required',
                Rule::exists('kelas_periode', 'id_kelas_periode')
                    ->where(function ($query) {
                        $query->where('status_aktif', true)
                            ->where('status_siklus', 'Aktif');
                    }),
            ],
            'id_siswa' => [
                'required',
                'array',
                'min:1',
            ],
            'id_siswa.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('pengguna', 'id_pengguna')
                    ->where(function ($query) {
                        $query
                            ->where('role', 'Siswa')
                            ->where('status_pengguna', 'Aktif')
                            ->where(function ($subQuery) {
                                $subQuery->whereNull('status_akademik')
                                    ->orWhere('status_akademik', 'Aktif');
                            });
                    }),
            ],
            'status_anggota' => [
                'required',
                Rule::in(['Aktif', 'Pindah', 'Keluar']),
            ],
        ], [
            'id_kelas_periode.required' => 'Kelas periode wajib dipilih.',
            'id_kelas_periode.exists' => 'Kelas periode tidak valid, tidak aktif, atau sudah menjadi arsip.',
            'id_siswa.required' => 'Pilih minimal satu siswa.',
            'id_siswa.array' => 'Format pilihan siswa tidak valid.',
            'id_siswa.min' => 'Pilih minimal satu siswa.',
            'id_siswa.*.exists' => 'Terdapat siswa yang tidak valid atau sudah tidak aktif.',
            'id_siswa.*.distinct' => 'Pilihan siswa tidak boleh berulang.',
            'status_anggota.required' => 'Status anggota wajib dipilih.',
            'status_anggota.in' => 'Status anggota tidak valid.',
        ]);

        $idKelasPeriode = (int) $validated['id_kelas_periode'];
        $target = KelasPeriode::with(['kelas', 'periodeSemester'])
            ->findOrFail($idKelasPeriode);

        if ($target->sudahDiarsipkan()) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Anggota kelas tidak dapat ditambahkan ke kelas periode arsip.',
                ]);
        }

        $idSiswaDipilih = collect($validated['id_siswa'])
            ->map(fn ($idSiswa) => (int) $idSiswa)
            ->unique()
            ->values();

        /*
         * Satu siswa hanya boleh aktif pada satu kelas dalam periode semester
         * yang sama. Status Pindah/Keluar tetap dapat dipakai sebagai histori.
         */
        if ($validated['status_anggota'] === 'Aktif') {
            $konflikPeriode = AnggotaKelas::with(['kelasPeriode.kelas', 'siswa'])
                ->whereIn('id_siswa', $idSiswaDipilih)
                ->where('status_anggota', 'Aktif')
                ->where('id_kelas_periode', '!=', $idKelasPeriode)
                ->whereHas('kelasPeriode', function ($query) use ($target) {
                    $query->where(
                        'id_periode_semester',
                        $target->id_periode_semester
                    );
                })
                ->get();

            if ($konflikPeriode->isNotEmpty()) {
                $contoh = $konflikPeriode
                    ->map(function (AnggotaKelas $item) {
                        $nama = $item->siswa->nama ?? ('ID ' . $item->id_siswa);
                        $kelas = $item->kelasPeriode?->kelas?->nama_kelas ?? '-';

                        return $nama . ' (sudah di ' . $kelas . ')';
                    })
                    ->unique()
                    ->take(5)
                    ->implode(', ');

                return back()
                    ->withInput()
                    ->withErrors([
                        'id_siswa' => 'Tidak dapat menambahkan siswa karena ada yang sudah aktif pada kelas lain di periode yang sama: ' . $contoh . '.',
                    ]);
            }
        }

        $idSiswaSudahTerdaftar = AnggotaKelas::query()
            ->where('id_kelas_periode', $idKelasPeriode)
            ->whereIn('id_siswa', $idSiswaDipilih)
            ->pluck('id_siswa')
            ->map(fn ($idSiswa) => (int) $idSiswa);

        $idSiswaBaru = $idSiswaDipilih
            ->diff($idSiswaSudahTerdaftar)
            ->values();

        if ($idSiswaBaru->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_siswa' => 'Semua siswa yang dipilih sudah terdaftar pada kelas periode tersebut.',
                ]);
        }

        $waktuSekarang = now();

        $dataInsert = $idSiswaBaru
            ->map(function ($idSiswa) use (
                $idKelasPeriode,
                $validated,
                $waktuSekarang
            ) {
                return [
                    'id_kelas_periode' => $idKelasPeriode,
                    'id_siswa' => $idSiswa,
                    'status_anggota' => $validated['status_anggota'],
                    'created_at' => $waktuSekarang,
                    'updated_at' => $waktuSekarang,
                ];
            })
            ->all();

        $jumlahDitambahkan = DB::transaction(function () use ($dataInsert) {
            return AnggotaKelas::query()->insertOrIgnore($dataInsert);
        });

        $jumlahDilewati = $idSiswaDipilih->count() - $jumlahDitambahkan;
        $pesan = $jumlahDitambahkan . ' siswa berhasil ditambahkan ke kelas.';

        if ($jumlahDilewati > 0) {
            $pesan .= ' ' . $jumlahDilewati
                . ' siswa dilewati karena sudah terdaftar.';
        }

        return redirect()
            ->route('admin.anggota-kelas.index')
            ->with('success', $pesan);
    }

    public function edit(AnggotaKelas $anggotaKela)
    {
        $anggotaKelas = $anggotaKela;
        $anggotaKelas->load('kelasPeriode');

        if ($anggotaKelas->kelasPeriode?->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.anggota-kelas.index')
                ->withErrors([
                    'anggota_kelas' => 'Anggota dari kelas periode arsip tidak dapat diedit.',
                ]);
        }

        $kelasPeriode = KelasPeriode::with([
                'kelas',
                'periodeSemester',
            ])
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->get();

        $siswa = Pengguna::where('role', 'Siswa')
            ->where('status_pengguna', 'Aktif')
            ->where(function ($query) {
                $query->whereNull('status_akademik')
                    ->orWhere('status_akademik', 'Aktif');
            })
            ->orderBy('nama')
            ->get();

        return view('admin.anggota-kelas.edit', compact(
            'anggotaKelas',
            'kelasPeriode',
            'siswa'
        ));
    }

    public function update(Request $request, AnggotaKelas $anggotaKela)
    {
        $anggotaKelas = $anggotaKela;
        $anggotaKelas->load('kelasPeriode');

        if ($anggotaKelas->kelasPeriode?->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.anggota-kelas.index')
                ->withErrors([
                    'anggota_kelas' => 'Anggota dari kelas periode arsip tidak dapat diubah.',
                ]);
        }

        $request->validate([
            'id_kelas_periode' => ['required', 'exists:kelas_periode,id_kelas_periode'],
            'id_siswa' => [
                'required',
                Rule::exists('pengguna', 'id_pengguna')
                    ->where(function ($query) {
                        $query->where('role', 'Siswa')
                            ->where('status_pengguna', 'Aktif')
                            ->where(function ($subQuery) {
                                $subQuery->whereNull('status_akademik')
                                    ->orWhere('status_akademik', 'Aktif');
                            });
                    }),
            ],
            'status_anggota' => ['required', Rule::in(['Aktif', 'Pindah', 'Keluar'])],
        ], [
            'id_kelas_periode.required' => 'Kelas periode wajib dipilih.',
            'id_siswa.required' => 'Siswa wajib dipilih.',
        ]);

        $target = KelasPeriode::findOrFail($request->id_kelas_periode);

        if (!$target->status_aktif || $target->sudahDiarsipkan()) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_kelas_periode' => 'Kelas periode tujuan tidak aktif atau sudah menjadi arsip.',
                ]);
        }

        $sudahAda = AnggotaKelas::where(
                'id_kelas_periode',
                $request->id_kelas_periode
            )
            ->where('id_siswa', $request->id_siswa)
            ->where(
                'id_anggota_kelas',
                '!=',
                $anggotaKelas->id_anggota_kelas
            )
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_siswa' => 'Siswa tersebut sudah terdaftar pada kelas periode ini.',
                ]);
        }

        if ($request->status_anggota === 'Aktif') {
            $sudahAktifDiKelasLain = AnggotaKelas::query()
                ->where('id_siswa', $request->id_siswa)
                ->where('status_anggota', 'Aktif')
                ->where('id_anggota_kelas', '!=', $anggotaKelas->id_anggota_kelas)
                ->whereHas('kelasPeriode', function ($query) use ($target) {
                    $query->where(
                        'id_periode_semester',
                        $target->id_periode_semester
                    );
                })
                ->exists();

            if ($sudahAktifDiKelasLain) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'id_siswa' => 'Siswa tersebut sudah aktif pada kelas lain di periode semester yang sama.',
                    ]);
            }
        }

        $anggotaKelas->update([
            'id_kelas_periode' => $request->id_kelas_periode,
            'id_siswa' => $request->id_siswa,
            'status_anggota' => $request->status_anggota,
        ]);

        return redirect()
            ->route('admin.anggota-kelas.index')
            ->with('success', 'Data anggota kelas berhasil diperbarui.');
    }

    public function destroy(AnggotaKelas $anggotaKela)
    {
        $anggotaKela->load('kelasPeriode');

        if ($anggotaKela->kelasPeriode?->sudahDiarsipkan()) {
            return redirect()
                ->route('admin.anggota-kelas.index')
                ->withErrors([
                    'anggota_kelas' => 'Anggota dari kelas periode arsip tidak dapat dihapus.',
                ]);
        }

        $anggotaKela->delete();

        return redirect()
            ->route('admin.anggota-kelas.index')
            ->with('success', 'Data anggota kelas berhasil dihapus.');
    }
}
