<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\NilaiMapel;
use App\Models\RaporSiswa;
use Illuminate\Support\Facades\Auth;

class RaporController extends Controller
{
    public function index()
    {
        $raporSiswa = RaporSiswa::with([
                'rekapKelas.kelasPeriode.kelas',
                'rekapKelas.kelasPeriode.periodeSemester',
                'rekapKelas.arsipBlockchainKelas',
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
            ])
            ->where('id_siswa', Auth::id())
            ->orderByDesc('id_rapor_siswa')
            ->get();

        return view('siswa.rapor.index', compact('raporSiswa'));
    }

    public function show(RaporSiswa $raporSiswa)
    {
        if ($raporSiswa->id_siswa !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke rapor ini.');
        }

        $raporSiswa->load([
            'rekapKelas.kelasPeriode.kelas',
            'rekapKelas.kelasPeriode.periodeSemester',
            'rekapKelas.kelasPeriode.waliKelas',
            'rekapKelas.arsipBlockchainKelas',
            'rekapKelas.arsipIpfsKelas',
            'arsipRaporSiswa',
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'siswa',
        ]);

        $nilaiMapel = NilaiMapel::with([
                'pengampuMapel.mataPelajaran',
                'pengampuMapel.guru',
            ])
            ->where('id_siswa', Auth::id())
            ->where('status_nilai', 'Dikirim')
            ->whereHas('pengampuMapel', function ($query) use ($raporSiswa) {
                $query->where('id_kelas_periode', $raporSiswa->id_kelas_periode)
                    ->where('status_aktif', true);
            })
            ->get();

        $arsipRapor = $raporSiswa->arsipRaporSiswa;
        $gatewayBase = rtrim((string) config('ipfs.pinata.gateway', 'https://gateway.pinata.cloud/ipfs'), '/');
        $pdfGatewayUrl = $arsipRapor?->cid_ipfs
            ? $gatewayBase . '/' . $arsipRapor->cid_ipfs
            : null;

        $arsipBlockchain = $raporSiswa->rekapKelas?->arsipBlockchainKelas;
        $arsipIpfsKelas = $raporSiswa->rekapKelas?->arsipIpfsKelas;
        $manifestGatewayUrl = $arsipBlockchain?->gateway_url_manifest
            ?: ($arsipIpfsKelas?->cid_manifest
                ? $gatewayBase . '/' . $arsipIpfsKelas->cid_manifest
                : null);

        return view('siswa.rapor.show', compact(
            'raporSiswa',
            'nilaiMapel',
            'arsipRapor',
            'arsipBlockchain',
            'arsipIpfsKelas',
            'pdfGatewayUrl',
            'manifestGatewayUrl'
        ));
    }
}