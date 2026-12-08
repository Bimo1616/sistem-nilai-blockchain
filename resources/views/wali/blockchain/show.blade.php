@extends('layouts.dashboard')

@section('title', 'Detail Nilai Final')
@section('page_title', 'Detail Nilai Final Kelas')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Detail Nilai Final Kelas</h2>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Kode Rekap:</strong> {{ $rekapKelas->kode_rekap }}</p>
            <p><strong>Kelas:</strong> {{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</p>
            <p>
                <strong>Periode:</strong>
                {{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                -
                {{ $kelasPeriode->periodeSemester->semester ?? '-' }}
            </p>
            <p><strong>Wali Kelas:</strong> {{ $kelasPeriode->waliKelas->nama ?? '-' }}</p>
            <p><strong>Status Rekap:</strong> {{ $rekapKelas->status_rekap }}</p>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div style="background: #fef3c7; color: #92400e; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('warning') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <strong>Proses belum berhasil:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h3 style="margin-bottom: 10px;">Ringkasan Nilai</h3>

        <div style="overflow-x: auto; margin-bottom: 25px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nama Siswa</th>

                        @foreach($pengampuMapel as $mapel)
                            <th style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $mapel->mataPelajaran->kode_mapel ?? '-' }}
                            </th>
                        @endforeach

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Rata-rata</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($anggotaKelas as $anggota)
                        @php
                            $total = 0;
                            $jumlah = 0;
                        @endphp

                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $anggota->siswa->nis ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $anggota->siswa->nama ?? '-' }}
                            </td>

                            @foreach($pengampuMapel as $mapel)
                                @php
                                    $key = $anggota->id_siswa . '-' . $mapel->id_mata_pelajaran;
                                    $nilai = $nilaiMapel[$key] ?? null;

                                    if (
                                        $nilai
                                        && $nilai->status_nilai === 'Dikirim'
                                        && $nilai->nilai_akhir !== null
                                    ) {
                                        $total += (float) $nilai->nilai_akhir;
                                        $jumlah++;
                                    }
                                @endphp

                                <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                    {{ $nilai?->nilai_akhir ?? '-' }}
                                </td>
                            @endforeach

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center; font-weight: bold;">
                                {{ $jumlah > 0 ? number_format($total / $jumlah, 2) : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ 4 + $pengampuMapel->count() }}"
                                style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;"
                            >
                                Belum ada siswa aktif pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h3 style="margin-bottom: 8px;">Capaian Kompetensi Siswa</h3>
        <p style="color: #6b7280; margin-top: 0; margin-bottom: 15px;">
            Klik nama siswa untuk melihat nilai dan Capaian Kompetensi setiap mata pelajaran.
        </p>

        <div style="margin-bottom: 25px;">
            @forelse($anggotaKelas as $anggota)
                <details style="border: 1px solid #d1d5db; border-radius: 10px; margin-bottom: 12px; overflow: hidden;">
                    <summary style="cursor: pointer; padding: 14px 16px; background: #f9fafb; font-weight: 600;">
                        {{ $anggota->siswa->nama ?? '-' }}
                        - NIS: {{ $anggota->siswa->nis ?? '-' }}
                    </summary>

                    <div style="padding: 15px; overflow-x: auto;">
                        <table style="width: 100%; min-width: 850px; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f3f4f6;">
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; width: 55px;">No</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 200px;">Mata Pelajaran</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; width: 100px;">Nilai Akhir</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; width: 90px;">Predikat</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 400px;">Capaian Kompetensi</th>
                                    <th style="border: 1px solid #e5e7eb; padding: 10px; width: 100px;">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pengampuMapel as $mapel)
                                    @php
                                        $key = $anggota->id_siswa . '-' . $mapel->id_mata_pelajaran;
                                        $nilai = $nilaiMapel[$key] ?? null;
                                    @endphp

                                    <tr>
                                        <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                            <strong>{{ $mapel->mataPelajaran->nama_mata_pelajaran ?? '-' }}</strong>
                                            <div style="font-size: 12px; color: #6b7280; margin-top: 3px;">
                                                Guru: {{ $mapel->guru->nama ?? '-' }}
                                            </div>
                                        </td>

                                        <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                            {{ $nilai?->nilai_akhir ?? '-' }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                            {{ $nilai?->predikat ?? '-' }}
                                        </td>

                                        <td style="border: 1px solid #e5e7eb; padding: 10px; white-space: pre-line; line-height: 1.5;">
                                            @if($nilai && filled($nilai->deskripsi))
                                                {{ $nilai->deskripsi }}
                                            @else
                                                <span style="color: #9ca3af;">
                                                    Capaian Kompetensi belum diisi oleh Guru Mata Pelajaran.
                                                </span>
                                            @endif
                                        </td>

                                        <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                            {{ $nilai?->status_nilai ?? 'Belum Diinput' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            @empty
                <div style="background: #fef3c7; color: #92400e; padding: 12px; border-radius: 8px;">
                    Belum ada siswa aktif pada kelas ini.
                </div>
            @endforelse
        </div>

        <div style="border: 1px solid #bfdbfe; background: #eff6ff; border-radius: 12px; padding: 16px; margin-bottom: 25px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">
                <div>
                    <h3 style="margin: 0 0 6px; color: #1e3a8a;">Tahap 2 - Dokumen PDF Rapor</h3>
                    <p style="margin: 0; color: #1e40af;">
                        PDF tersedia: <strong>{{ $jumlahPdfTersedia }}</strong>
                        dari <strong>{{ $daftarRaporSiswa->count() }}</strong> siswa.
                    </p>
                </div>

                @if($rekapKelas->status_rekap === 'Siap Upload Blockchain')
                    <form
                        action="{{ route('wali.blockchain.generate-pdf', $rekapKelas->id_rekap_kelas) }}"
                        method="POST"
                        onsubmit="return confirm('Generate atau buat ulang PDF rapor seluruh siswa?')"
                    >
                        @csrf

                        <button
                            type="submit"
                            style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer;"
                        >
                            {{ $jumlahPdfTersedia > 0 ? 'Generate Ulang Semua PDF' : 'Generate PDF Rapor' }}
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        disabled
                        style="background: #9ca3af; color: white; border: none; padding: 10px 14px; border-radius: 8px;"
                    >
                        Generate PDF Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>

        <div style="overflow-x: auto; margin-bottom: 25px;">
            <table style="width: 100%; min-width: 1150px; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nama Siswa</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status PDF</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nama File</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Ukuran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 280px;">SHA-256</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Waktu Generate</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 180px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarRaporSiswa as $rapor)
                        @php
                            $arsip = $rapor->arsipRaporSiswa;
                        @endphp

                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $rapor->siswa->nis ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $rapor->siswa->nama ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if($arsip?->status_pdf === 'Tersedia')
                                    <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 999px;">
                                        Tersedia
                                    </span>
                                @elseif($arsip?->status_pdf === 'Gagal')
                                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 999px;">
                                        Gagal
                                    </span>
                                @else
                                    <span style="background: #f3f4f6; color: #4b5563; padding: 4px 8px; border-radius: 999px;">
                                        Belum Dibuat
                                    </span>
                                @endif

                                @if($arsip && filled($arsip->pesan_error))
                                    <div style="color: #b91c1c; font-size: 12px; margin-top: 7px; max-width: 260px;">
                                        {{ $arsip->pesan_error }}
                                    </div>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $arsip?->nama_file ?? '-' }}

                                @if($arsip?->versi_pdf)
                                    <div style="font-size: 12px; color: #6b7280; margin-top: 3px;">
                                        Versi {{ $arsip->versi_pdf }}
                                    </div>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $arsip?->ukuran_file ? number_format($arsip->ukuran_file / 1024, 2) . ' KB' : '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; word-break: break-all; font-family: monospace; font-size: 12px;">
                                {{ $arsip?->hash_sha256 ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $arsip?->digenerate_pada?->format('d-m-Y H:i:s') ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if($arsip?->status_pdf === 'Tersedia')
                                    <a
                                        href="{{ route('wali.blockchain.rapor.preview', [$rekapKelas->id_rekap_kelas, $rapor->id_rapor_siswa]) }}"
                                        target="_blank"
                                        rel="noopener"
                                        style="display: inline-block; background: #0f766e; color: white; text-decoration: none; padding: 7px 10px; border-radius: 7px; margin: 2px;"
                                    >
                                        Preview
                                    </a>

                                    <a
                                        href="{{ route('wali.blockchain.rapor.download', [$rekapKelas->id_rekap_kelas, $rapor->id_rapor_siswa]) }}"
                                        style="display: inline-block; background: #374151; color: white; text-decoration: none; padding: 7px 10px; border-radius: 7px; margin: 2px;"
                                    >
                                        Download
                                    </a>
                                @else
                                    <span style="color: #9ca3af;">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Data rapor siswa belum dibuat oleh proses validasi Kepala Sekolah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="border: 1px solid #c4b5fd; background: #f5f3ff; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">
                <div>
                    <h3 style="margin: 0 0 6px; color: #5b21b6;">Tahap 3 - Upload PDF ke IPFS</h3>
                    <p style="margin: 0; color: #6d28d9;">
                        IPFS berhasil: <strong>{{ $jumlahIpfsBerhasil }}</strong>
                        dari <strong>{{ $daftarRaporSiswa->count() }}</strong> PDF.
                    </p>
                </div>

                @if($ipfsConfigured && $semuaPdfTersedia && !$semuaIpfsBerhasil)
                    <form
                        action="{{ route('wali.blockchain.ipfs.upload-all', $rekapKelas->id_rekap_kelas) }}"
                        method="POST"
                        onsubmit="return confirm('Upload semua PDF rapor yang belum memiliki CID ke IPFS?')"
                    >
                        @csrf

                        <button
                            type="submit"
                            style="background: #7c3aed; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer;"
                        >
                            Upload Semua PDF ke IPFS
                        </button>
                    </form>
                @elseif($semuaIpfsBerhasil)
                    <span style="background: #dcfce7; color: #166534; padding: 8px 12px; border-radius: 999px; font-weight: 600;">
                        Semua PDF Sudah di IPFS
                    </span>
                @else
                    <button
                        type="button"
                        disabled
                        style="background: #9ca3af; color: white; border: none; padding: 10px 14px; border-radius: 8px;"
                    >
                        Upload IPFS Belum Tersedia
                    </button>
                @endif
            </div>

            @if(!$ipfsConfigured)
                <div style="background: #fee2e2; color: #991b1b; padding: 11px; border-radius: 8px; margin-top: 14px;">
                    Konfigurasi IPFS belum aktif. Tambahkan <strong>PINATA_JWT</strong>
                    pada file <code>.env</code>, lalu jalankan
                    <code>php artisan optimize:clear</code>.
                </div>
            @elseif(!$semuaPdfTersedia)
                <div style="background: #fef3c7; color: #92400e; padding: 11px; border-radius: 8px; margin-top: 14px;">
                    Semua PDF harus berstatus Tersedia sebelum tombol upload seluruh kelas dapat digunakan.
                </div>
            @endif

            <div style="background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; padding: 11px; border-radius: 8px; margin-top: 14px;">
                <strong>Perhatian:</strong> tahap ini memakai IPFS publik. Gunakan data siswa dummy
                untuk pengujian atau terapkan enkripsi sebelum digunakan pada data siswa nyata.
            </div>
        </div>

        <div style="overflow-x: auto; margin-bottom: 25px;">
            <table style="width: 100%; min-width: 1250px; border-collapse: collapse;">
                <thead>
                    <tr style="background: #faf5ff;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Siswa</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status IPFS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 330px;">CID</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Provider</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Waktu Upload</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 220px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarRaporSiswa as $rapor)
                        @php
                            $arsip = $rapor->arsipRaporSiswa;
                        @endphp

                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <strong>{{ $rapor->siswa->nama ?? '-' }}</strong>
                                <div style="font-size: 12px; color: #6b7280; margin-top: 3px;">
                                    NIS: {{ $rapor->siswa->nis ?? '-' }}
                                </div>
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if($arsip?->status_ipfs === 'Berhasil')
                                    <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 999px;">
                                        Berhasil
                                    </span>

                                    @if($arsip->ipfs_duplicate)
                                        <div style="font-size: 11px; color: #6b7280; margin-top: 5px;">
                                            CID sudah pernah dipin
                                        </div>
                                    @endif
                                @elseif($arsip?->status_ipfs === 'Gagal')
                                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 999px;">
                                        Gagal
                                    </span>
                                @else
                                    <span style="background: #f3f4f6; color: #4b5563; padding: 4px 8px; border-radius: 999px;">
                                        Belum Diunggah
                                    </span>
                                @endif

                                @if($arsip && filled($arsip->pesan_error_ipfs))
                                    <div style="color: #b91c1c; font-size: 12px; margin-top: 7px; max-width: 280px;">
                                        {{ $arsip->pesan_error_ipfs }}
                                    </div>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; word-break: break-all; font-family: monospace; font-size: 12px;">
                                {{ $arsip?->cid_ipfs ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $arsip?->provider_ipfs ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $arsip?->diupload_ipfs_pada?->format('d-m-Y H:i:s') ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if($arsip?->status_ipfs === 'Berhasil' && filled($arsip->cid_ipfs))
                                    <a
                                        href="{{ $ipfsGatewayBase . '/' . $arsip->cid_ipfs }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        style="display: inline-block; background: #0f766e; color: white; text-decoration: none; padding: 7px 10px; border-radius: 7px; margin: 2px;"
                                    >
                                        Buka IPFS
                                    </a>
                                @elseif($ipfsConfigured && $arsip?->status_pdf === 'Tersedia')
                                    <form
                                        action="{{ route('wali.blockchain.ipfs.upload-one', [$rekapKelas->id_rekap_kelas, $rapor->id_rapor_siswa]) }}"
                                        method="POST"
                                        style="display: inline;"
                                        onsubmit="return confirm('Upload PDF rapor siswa ini ke IPFS?')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            style="background: #7c3aed; color: white; border: none; padding: 7px 10px; border-radius: 7px; cursor: pointer;"
                                        >
                                            {{ $arsip?->status_ipfs === 'Gagal' ? 'Coba Lagi' : 'Upload IPFS' }}
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #9ca3af;">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Data rapor siswa belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($arsipIpfsKelas)
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; padding: 16px; border-radius: 10px; margin-bottom: 20px;">
                <h3 style="margin-top: 0; color: #065f46;">Manifest IPFS Kelas</h3>

                <p>
                    <strong>Status:</strong>
                    {{ $arsipIpfsKelas->status_ipfs }}
                </p>

                <p>
                    <strong>Jumlah Dokumen:</strong>
                    {{ $arsipIpfsKelas->jumlah_dokumen }}
                </p>

                <p><strong>CID Manifest:</strong></p>
                <p style="word-break: break-all; font-family: monospace;">
                    {{ $arsipIpfsKelas->cid_manifest ?? '-' }}
                </p>

                <p><strong>Full Gateway URL Manifest:</strong></p>
                <p style="word-break: break-all; font-family: monospace;">
                    @if(filled($arsipIpfsKelas->cid_manifest))
                        {{ rtrim($ipfsGatewayBase, '/') . '/' . $arsipIpfsKelas->cid_manifest }}
                    @else
                        -
                    @endif
                </p>

                <p><strong>SHA-256 Manifest:</strong></p>
                <p style="word-break: break-all; font-family: monospace;">
                    {{ $arsipIpfsKelas->hash_sha256_manifest ?? '-' }}
                </p>

                @if($arsipIpfsKelas->status_ipfs === 'Berhasil' && filled($arsipIpfsKelas->cid_manifest))
                    <a
                        href="{{ $ipfsGatewayBase . '/' . $arsipIpfsKelas->cid_manifest }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        style="display: inline-block; background: #047857; color: white; text-decoration: none; padding: 8px 11px; border-radius: 7px; margin-right: 5px;"
                    >
                        Buka Manifest di IPFS
                    </a>

                    <a
                        href="{{ route('wali.blockchain.ipfs.manifest', $rekapKelas->id_rekap_kelas) }}"
                        target="_blank"
                        rel="noopener"
                        style="display: inline-block; background: #374151; color: white; text-decoration: none; padding: 8px 11px; border-radius: 7px;"
                    >
                        Lihat JSON Lokal
                    </a>
                @endif

                @if(filled($arsipIpfsKelas->pesan_error))
                    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-top: 12px;">
                        {{ $arsipIpfsKelas->pesan_error }}
                    </div>
                @endif
            </div>
        @endif

        @if($rekapKelas->arsipBlockchainKelas)
            @php
                $buktiBlockchain = $rekapKelas->arsipBlockchainKelas;
                $contractExplorerUrl = filled($buktiBlockchain->alamat_smart_contract)
                    ? rtrim(config('blockchain.explorer_url'), '/') . '/address/' . $buktiBlockchain->alamat_smart_contract
                    : null;
            @endphp
            <div style="background:#f8fafc;border:1px solid #cbd5e1;padding:18px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
                    <div>
                        <h3 style="margin:0 0 5px;">Bukti Digital Blockchain & IPFS</h3>
                        <p style="margin:0;color:#64748b;">
                            Arsip kelas telah memiliki bukti transaksi, manifest IPFS, hash integritas, contract, dan wallet pengunggah.
                        </p>
                    </div>
                    <span style="background:{{ $buktiBlockchain->status_blockchain === 'Berhasil' ? '#dcfce7' : '#fef3c7' }};color:{{ $buktiBlockchain->status_blockchain === 'Berhasil' ? '#166534' : '#92400e' }};padding:6px 10px;border-radius:999px;font-size:12px;font-weight:700;">
                        {{ $buktiBlockchain->status_blockchain }}
                    </span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>Transaction Hash</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->transaction_hash ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>Smart Contract</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->alamat_smart_contract ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>Wallet Pengunggah</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->wallet_address ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>Jaringan / Block</strong>
                        <div style="margin-top:6px;">{{ $buktiBlockchain->jaringan_blockchain ?? '-' }} @if($buktiBlockchain->chain_id) ({{ $buktiBlockchain->chain_id }}) @endif</div>
                        <div style="font-family:monospace;font-size:12px;margin-top:4px;">Block {{ $buktiBlockchain->block_number ?? '-' }} · Gas {{ $buktiBlockchain->gas_used ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>CID Manifest</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->cid_manifest ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;">
                        <strong>SHA-256 Manifest</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->hash_manifest ?? $buktiBlockchain->hash_arsip_nilai ?? '-' }}</div>
                    </div>
                    <div style="background:white;border:1px solid #e2e8f0;padding:13px;border-radius:9px;grid-column:1 / -1;">
                        <strong>Full Gateway URL Manifest</strong>
                        <div style="word-break:break-all;font-family:monospace;font-size:12px;margin-top:6px;">{{ $buktiBlockchain->gateway_url_manifest ?? ($buktiBlockchain->cid_manifest ? rtrim($ipfsGatewayBase, '/') . '/' . $buktiBlockchain->cid_manifest : '-') }}</div>
                    </div>
                </div>

                <p style="margin:12px 0 0;"><strong>Waktu Pencatatan:</strong> {{ $buktiBlockchain->diupload_pada?->format('d-m-Y H:i:s') ?? '-' }}</p>

                <div style="display:flex;gap:7px;flex-wrap:wrap;margin-top:14px;">
                    @if(filled($buktiBlockchain->gateway_url_manifest) || filled($buktiBlockchain->cid_manifest))
                        <a href="{{ $buktiBlockchain->gateway_url_manifest ?: rtrim($ipfsGatewayBase, '/') . '/' . $buktiBlockchain->cid_manifest }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;background:#047857;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka Manifest IPFS</a>
                    @endif
                    @if(filled($buktiBlockchain->explorer_url))
                        <a href="{{ $buktiBlockchain->explorer_url }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;background:#2563eb;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka Transaksi di Arbiscan</a>
                    @endif
                    @if($contractExplorerUrl)
                        <a href="{{ $contractExplorerUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;background:#374151;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka Smart Contract</a>
                    @endif
                    @if($buktiBlockchain->status_blockchain === 'Berhasil')
                        <a href="{{ route('verifikasi-arsip.show', $rekapKelas->kode_rekap) }}" target="_blank" rel="noopener" style="display:inline-block;background:#7c3aed;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Verifikasi Bukti Digital</a>
                        <a href="{{ route('verifikasi-arsip.json', $rekapKelas->kode_rekap) }}" target="_blank" rel="noopener" style="display:inline-block;background:#64748b;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Bukti JSON</a>
                    @endif
                </div>
            </div>
        @endif

        <div id="panel-arbitrum" style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <h3 style="margin-top: 0;">Tahap 4 - Catat Manifest ke Arbitrum Sepolia</h3>

            @if($arsipIpfsKelas?->status_ipfs === 'Berhasil')
                @if(blank(config('blockchain.contract_address')))
                    <div style="background: #fef3c7; color: #92400e; padding: 10px; border-radius: 8px; margin-bottom: 12px;">
                        SMART_CONTRACT_ADDRESS belum diisi pada file .env.
                    </div>
                @endif

                <p style="color: #166534;">
                    Manifest IPFS sudah siap. Klik tombol di bawah untuk menghubungkan MetaMask,
                    mengecek jaringan Arbitrum Sepolia dan otorisasi wallet, lalu mengirim CID manifest,
                    full Pinata gateway URL, dan hash manifest ke smart contract V2.
                </p>

                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px;">
                    <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px;">
                        <strong>Network:</strong><br>
                        {{ config('blockchain.network_name') }}
                        ({{ config('blockchain.chain_id') }})
                    </div>

                    <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px; word-break: break-all;">
                        <strong>Smart Contract:</strong><br>
                        <span id="contract-address-text">{{ config('blockchain.contract_address') ?: '-' }}</span>
                    </div>

                    <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px; word-break: break-all;">
                        <strong>CID Manifest:</strong><br>
                        {{ $arsipIpfsKelas->cid_manifest }}
                    </div>

                    <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px; word-break: break-all;">
                        <strong>Full Gateway URL:</strong><br>
                        {{ rtrim($ipfsGatewayBase, '/') . '/' . $arsipIpfsKelas->cid_manifest }}
                    </div>

                    <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px; word-break: break-all;">
                        <strong>SHA-256 Manifest:</strong><br>
                        {{ $arsipIpfsKelas->hash_sha256_manifest }}
                    </div>
                </div>

                <div style="margin-bottom: 12px;">
                    <button
                        type="button"
                        id="btn-connect-wallet"
                        style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; margin-right: 6px;"
                    >
                        Hubungkan MetaMask
                    </button>

                    <button
                        type="button"
                        id="btn-check-contract"
                        style="background: #4b5563; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; margin-right: 6px;"
                    >
                        Cek Status di Contract
                    </button>

                    <button
                        type="button"
                        id="btn-upload-blockchain"
                        @if($rekapKelas->status_rekap === 'Tercatat di Blockchain' || blank(config('blockchain.contract_address')))
                            disabled
                        @endif
                        style="background: {{ $rekapKelas->status_rekap === 'Tercatat di Blockchain' || blank(config('blockchain.contract_address')) ? '#9ca3af' : '#16a34a' }}; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: {{ $rekapKelas->status_rekap === 'Tercatat di Blockchain' || blank(config('blockchain.contract_address')) ? 'not-allowed' : 'pointer' }};"
                    >
                        Upload ke Blockchain
                    </button>
                </div>

                <div id="wallet-info" style="background: white; border: 1px solid #bfdbfe; padding: 10px; border-radius: 8px; margin-bottom: 10px; display: none;"></div>

                <div id="blockchain-status" style="background: white; border: 1px solid #bfdbfe; padding: 10px; border-radius: 8px; color: #1f2937;">
                    Status: Belum terhubung ke MetaMask.
                </div>
            @else
                <p style="color: #92400e;">
                    Selesaikan upload IPFS dan pembuatan manifest sebelum melakukan pencatatan blockchain.
                </p>

                <button
                    type="button"
                    disabled
                    style="background: #9ca3af; color: white; border: none; padding: 10px 14px; border-radius: 8px;"
                >
                    Upload ke Blockchain Belum Tersedia
                </button>
            @endif
        </div>

        @if(
            $rekapKelas->status_rekap === 'Tercatat di Blockchain'
            && $rekapKelas->arsipBlockchainKelas?->status_blockchain === 'Berhasil'
            && ($kelasPeriode->periodeSemester->semester ?? null) === 'Ganjil'
        )
            <div style="background:#eff6ff;border:1px solid #bfdbfe;padding:16px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div>
                        <h3 style="margin:0 0 6px;color:#1d4ed8;">Tahap 5 - Lanjut Semester</h3>
                        <p style="margin:0;color:#1e40af;">
                            Blockchain semester Ganjil sudah berhasil. Seluruh siswa dapat dilanjutkan otomatis ke kelas yang sama pada semester Genap di tahun ajaran yang sama.
                        </p>
                    </div>
                    <a href="{{ route('wali.lanjut-semester.show', $kelasPeriode->id_kelas_periode) }}"
                       style="display:inline-block;background:#2563eb;color:white;text-decoration:none;padding:10px 14px;border-radius:8px;font-weight:700;">
                        Proses Lanjut Semester
                    </a>
                </div>
            </div>
        @endif

        @if(
            $rekapKelas->status_rekap === 'Tercatat di Blockchain'
            && $rekapKelas->arsipBlockchainKelas?->status_blockchain === 'Berhasil'
            && ($kelasPeriode->periodeSemester->semester ?? null) === 'Genap'
            && (int) ($kelasPeriode->kelas->tingkat ?? 0) < 9
        )
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:16px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div>
                        <h3 style="margin:0 0 6px;color:#166534;">Tahap 5 - Kenaikan Kelas</h3>
                        <p style="margin:0;color:#15803d;">
                            Blockchain sudah berhasil. Kamu sekarang dapat membuat draft pembagian siswa ke kelas tingkat berikutnya.
                            Semua siswa wajib mendapatkan satu kelas tujuan sebelum finalisasi.
                        </p>
                    </div>
                    <a href="{{ route('wali.kenaikan-kelas.show', $kelasPeriode->id_kelas_periode) }}"
                       style="display:inline-block;background:#16a34a;color:white;text-decoration:none;padding:10px 14px;border-radius:8px;font-weight:700;">
                        Atur Kenaikan Kelas
                    </a>
                </div>
            </div>
        @endif

        @if(
            $rekapKelas->status_rekap === 'Tercatat di Blockchain'
            && $rekapKelas->arsipBlockchainKelas?->status_blockchain === 'Berhasil'
            && ($kelasPeriode->periodeSemester->semester ?? null) === 'Genap'
            && (int) ($kelasPeriode->kelas->tingkat ?? 0) === 9
        )
            <div style="background:#f5f3ff;border:1px solid #ddd6fe;padding:16px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div>
                        <h3 style="margin:0 0 6px;color:#6d28d9;">Tahap 5 - Kelulusan Kelas 9</h3>
                        <p style="margin:0;color:#7c3aed;">
                            Blockchain kelas 9 semester Genap sudah berhasil. Tentukan status Lulus atau Pindah untuk seluruh siswa, simpan sebagai draft, lalu finalisasi setelah 100% selesai.
                        </p>
                    </div>
                    <a href="{{ route('wali.kelulusan.show', $kelasPeriode->id_kelas_periode) }}"
                       style="display:inline-block;background:#7c3aed;color:white;text-decoration:none;padding:10px 14px;border-radius:8px;font-weight:700;">
                        Proses Kelulusan
                    </a>
                </div>
            </div>
        @endif

        @if($arsipIpfsKelas?->status_ipfs === 'Berhasil')
            <script src="https://cdn.jsdelivr.net/npm/ethers@6.13.4/dist/ethers.umd.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const blockchainConfig = {
                        kodeRekap: @json($rekapKelas->kode_rekap),
                        cidManifest: @json($arsipIpfsKelas->cid_manifest),
                        gatewayUrlManifest: @json(rtrim($ipfsGatewayBase, '/') . '/' . $arsipIpfsKelas->cid_manifest),
                        hashManifest: @json($arsipIpfsKelas->hash_sha256_manifest),
                        jumlahDokumen: @json((int) $arsipIpfsKelas->jumlah_dokumen),
                        contractAddress: @json(config('blockchain.contract_address')),
                        chainId: @json((int) config('blockchain.chain_id')),
                        chainIdHex: @json(config('blockchain.chain_id_hex')),
                        networkName: @json(config('blockchain.network_name')),
                        rpcUrl: @json(config('blockchain.rpc_url')),
                        explorerUrl: @json(config('blockchain.explorer_url')),
                        currencySymbol: @json(config('blockchain.currency_symbol')),
                        abiUrl: @json(asset('blockchain/ArsipNilaiAkademikABI.json') . '?v=2'),
                        saveUrl: @json(route('wali.blockchain.simpan-transaksi', $rekapKelas->id_rekap_kelas)),
                        csrfToken: @json(csrf_token()),
                        alreadyRecorded: @json($rekapKelas->status_rekap === 'Tercatat di Blockchain'),
                    };

                    const btnConnect = document.getElementById('btn-connect-wallet');
                    const btnCheck = document.getElementById('btn-check-contract');
                    const btnUpload = document.getElementById('btn-upload-blockchain');
                    const walletInfo = document.getElementById('wallet-info');
                    const statusBox = document.getElementById('blockchain-status');

                    let provider = null;
                    let signer = null;
                    let walletAddress = null;
                    let contractAbi = null;
                    let contract = null;

                    function tampilStatus(message, type = 'info') {
                        if (!statusBox) return;

                        const colors = {
                            info: ['#ffffff', '#1f2937', '#bfdbfe'],
                            success: ['#dcfce7', '#166534', '#86efac'],
                            warning: ['#fef3c7', '#92400e', '#facc15'],
                            error: ['#fee2e2', '#991b1b', '#fecaca'],
                        };

                        const color = colors[type] || colors.info;
                        statusBox.style.background = color[0];
                        statusBox.style.color = color[1];
                        statusBox.style.borderColor = color[2];
                        statusBox.textContent = message;
                    }

                    function normalisasiHashManifest(hash) {
                        const cleanHash = String(hash || '').trim().replace(/^0x/i, '');

                        if (!/^[a-fA-F0-9]{64}$/.test(cleanHash)) {
                            throw new Error('SHA-256 manifest harus 64 karakter hex.');
                        }

                        return '0x' + cleanHash;
                    }

                    async function pastikanMetaMask() {
                        if (!window.ethereum) {
                            throw new Error('MetaMask belum terpasang pada browser.');
                        }

                        const activeChainId = await window.ethereum.request({
                            method: 'eth_chainId',
                        });

                        if (activeChainId.toLowerCase() !== blockchainConfig.chainIdHex.toLowerCase()) {
                            try {
                                await window.ethereum.request({
                                    method: 'wallet_switchEthereumChain',
                                    params: [{ chainId: blockchainConfig.chainIdHex }],
                                });
                            } catch (switchError) {
                                if (switchError.code === 4902) {
                                    await window.ethereum.request({
                                        method: 'wallet_addEthereumChain',
                                        params: [{
                                            chainId: blockchainConfig.chainIdHex,
                                            chainName: blockchainConfig.networkName,
                                            nativeCurrency: {
                                                name: blockchainConfig.currencySymbol,
                                                symbol: blockchainConfig.currencySymbol,
                                                decimals: 18,
                                            },
                                            rpcUrls: [blockchainConfig.rpcUrl],
                                            blockExplorerUrls: [blockchainConfig.explorerUrl],
                                        }],
                                    });
                                } else {
                                    throw switchError;
                                }
                            }
                        }
                    }

                    async function buatContract() {
                        if (!contractAbi) {
                            const response = await fetch(blockchainConfig.abiUrl);

                            if (!response.ok) {
                                throw new Error('ABI smart contract tidak dapat dibaca.');
                            }

                            contractAbi = await response.json();
                        }

                        provider = new ethers.BrowserProvider(window.ethereum);
                        signer = await provider.getSigner();
                        walletAddress = await signer.getAddress();

                        contract = new ethers.Contract(
                            blockchainConfig.contractAddress,
                            contractAbi,
                            signer
                        );

                        return contract;
                    }

                    async function hubungkanWallet() {
                        if (!blockchainConfig.contractAddress) {
                            throw new Error('SMART_CONTRACT_ADDRESS belum diisi pada .env.');
                        }

                        await pastikanMetaMask();

                        await window.ethereum.request({
                            method: 'eth_requestAccounts',
                        });

                        await buatContract();

                        walletInfo.style.display = 'block';
                        walletInfo.innerHTML = '<strong>Wallet terhubung:</strong><br><span style="word-break: break-all; font-family: monospace;">'
                            + walletAddress
                            + '</span><br><strong>Network:</strong> '
                            + blockchainConfig.networkName
                            + ' ('
                            + blockchainConfig.chainId
                            + ')';

                        tampilStatus('MetaMask berhasil terhubung ke Arbitrum Sepolia.', 'success');
                    }

                    async function cekStatusContract() {
                        await hubungkanWallet();

                        const diizinkan = await contract.uploaderDiizinkan(walletAddress);

                        if (!diizinkan) {
                            tampilStatus(
                                'Wallet terhubung tetapi BELUM diizinkan oleh owner smart contract. Owner harus menjalankan setUploader(wallet, true) di Remix.',
                                'warning'
                            );
                            return;
                        }

                        const sudahAda = await contract.cekArsipAda(
                            blockchainConfig.kodeRekap
                        );

                        if (sudahAda) {
                            tampilStatus(
                                'Kode rekap ini sudah tercatat di smart contract. Jangan upload ulang.',
                                'warning'
                            );
                        } else {
                            tampilStatus(
                                'Kode rekap belum tercatat di smart contract. Data siap diupload.',
                                'success'
                            );
                        }
                    }

                    function nilaiBigIntMaksimum(...values) {
                        return values.reduce(function (maksimum, value) {
                            if (value === null || value === undefined) {
                                return maksimum;
                            }

                            const kandidat = BigInt(value);
                            return kandidat > maksimum ? kandidat : maksimum;
                        }, 0n);
                    }

                    function formatGwei(value) {
                        if (value === null || value === undefined) {
                            return '-';
                        }

                        return Number(ethers.formatUnits(value, 'gwei')).toFixed(6).replace(/0+$/, '').replace(/\.$/, '');
                    }

                    async function estimasiParameterGas(hashManifestBytes32) {
                        if (!provider || !contract) {
                            throw new Error('Provider blockchain belum siap. Hubungkan MetaMask terlebih dahulu.');
                        }

                        // Ambil rekomendasi EIP-1559 dan base fee block terbaru secara bersamaan.
                        const [feeData, latestBlock] = await Promise.all([
                            provider.getFeeData(),
                            provider.getBlock('latest'),
                        ]);

                        const baseFeePerGas = latestBlock?.baseFeePerGas ?? 0n;
                        const rekomendasiMaxFee = feeData?.maxFeePerGas ?? feeData?.gasPrice ?? 0n;
                        const rekomendasiPriorityFee = feeData?.maxPriorityFeePerGas ?? 0n;

                        // Margin 2x base fee agar transaksi tidak langsung gagal ketika base fee
                        // naik sesaat antara estimasi dan pengiriman transaksi.
                        const maxFeeDinamis = baseFeePerGas > 0n
                            ? (baseFeePerGas * 2n) + rekomendasiPriorityFee
                            : rekomendasiMaxFee;

                        // 0.50 gwei adalah safety floor untuk Arbitrum Sepolia pada aplikasi ini.
                        // Ini hanya MAXIMUM CAP, bukan harga yang pasti dibayar. Harga aktual tetap
                        // mengikuti base fee + priority fee jaringan sampai batas tersebut.
                        const safetyFloorMaxFee = ethers.parseUnits('0.50', 'gwei');

                        const maxFeePerGas = nilaiBigIntMaksimum(
                            rekomendasiMaxFee,
                            maxFeeDinamis,
                            safetyFloorMaxFee,
                            rekomendasiPriorityFee
                        );

                        const txOverrides = {
                            maxFeePerGas: maxFeePerGas,
                            maxPriorityFeePerGas: rekomendasiPriorityFee,
                        };

                        // Estimasi gas eksekusi contract kemudian beri buffer 20%.
                        const gasEstimate = await contract.catatArsip.estimateGas(
                            blockchainConfig.kodeRekap,
                            blockchainConfig.cidManifest,
                            blockchainConfig.gatewayUrlManifest,
                            hashManifestBytes32,
                            BigInt(blockchainConfig.jumlahDokumen),
                            txOverrides
                        );

                        const gasLimit = (gasEstimate * 120n + 99n) / 100n;

                        return {
                            baseFeePerGas,
                            rekomendasiMaxFee,
                            rekomendasiPriorityFee,
                            maxFeePerGas,
                            gasEstimate,
                            gasLimit,
                            txOverrides: {
                                ...txOverrides,
                                gasLimit,
                            },
                        };
                    }

                    async function simpanReceiptKeLaravel(receipt) {
                        const body = {
                            transaction_hash: receipt.hash,
                            block_number: Number(receipt.blockNumber),
                            wallet_address: walletAddress,
                            contract_address: blockchainConfig.contractAddress,
                            chain_id: blockchainConfig.chainId,
                            network_name: blockchainConfig.networkName,
                            cid_manifest: blockchainConfig.cidManifest,
                            gateway_url_manifest: blockchainConfig.gatewayUrlManifest,
                            hash_manifest: blockchainConfig.hashManifest,
                            jumlah_dokumen: blockchainConfig.jumlahDokumen,
                            gas_used: receipt.gasUsed ? receipt.gasUsed.toString() : null,
                        };

                        const response = await fetch(blockchainConfig.saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': blockchainConfig.csrfToken,
                            },
                            body: JSON.stringify(body),
                        });

                        const result = await response.json().catch(function () {
                            return {};
                        });

                        if (!response.ok) {
                            throw new Error(result.message || 'Transaksi berhasil di blockchain, tetapi gagal disimpan ke database.');
                        }

                        return result;
                    }

                    async function uploadKeBlockchain() {
                        if (blockchainConfig.alreadyRecorded) {
                            tampilStatus('Data rekap ini sudah tercatat di blockchain.', 'warning');
                            return;
                        }

                        try {
                            btnUpload.disabled = true;
                            btnUpload.style.background = '#9ca3af';
                            tampilStatus('Menghubungkan MetaMask...', 'info');

                            await hubungkanWallet();

                            tampilStatus('Mengecek otorisasi wallet dan status kode rekap...', 'info');

                            const diizinkan = await contract.uploaderDiizinkan(walletAddress);
                            if (!diizinkan) {
                                throw new Error('Wallet belum diizinkan oleh owner smart contract. Jalankan setUploader(wallet, true) dari wallet owner di Remix.');
                            }

                            const sudahAda = await contract.cekArsipAda(blockchainConfig.kodeRekap);

                            if (sudahAda) {
                                throw new Error('Kode rekap ini sudah tercatat di smart contract.');
                            }

                            const hashManifestBytes32 = normalisasiHashManifest(
                                blockchainConfig.hashManifest
                            );

                            tampilStatus('Mengestimasi gas Arbitrum Sepolia secara otomatis...', 'info');

                            const gas = await estimasiParameterGas(hashManifestBytes32);

                            tampilStatus(
                                'Estimasi gas siap. Base fee: '
                                    + formatGwei(gas.baseFeePerGas)
                                    + ' gwei · Max fee cap: '
                                    + formatGwei(gas.maxFeePerGas)
                                    + ' gwei · Gas limit: '
                                    + gas.gasLimit.toString()
                                    + '. Silakan konfirmasi transaksi di MetaMask.',
                                'info'
                            );

                            const tx = await contract.catatArsip(
                                blockchainConfig.kodeRekap,
                                blockchainConfig.cidManifest,
                                blockchainConfig.gatewayUrlManifest,
                                hashManifestBytes32,
                                BigInt(blockchainConfig.jumlahDokumen),
                                gas.txOverrides
                            );

                            tampilStatus('Transaksi dikirim. Menunggu konfirmasi block: ' + tx.hash, 'info');

                            const receipt = await tx.wait();

                            tampilStatus('Transaksi berhasil. Menyimpan bukti transaksi ke database...', 'info');

                            const result = await simpanReceiptKeLaravel(receipt);

                            tampilStatus(result.message + ' Halaman akan dimuat ulang.', 'success');

                            setTimeout(function () {
                                window.location.href = result.redirect_url || window.location.href;
                            }, 1600);
                        } catch (error) {
                            console.error(error);
                            let message = error?.shortMessage || error?.reason || error?.message || 'Terjadi kesalahan saat upload blockchain.';

                            const lowerMessage = String(message).toLowerCase();
                            if (lowerMessage.includes('max fee per gas less than block base fee')) {
                                message = 'Base fee jaringan berubah lebih cepat dari estimasi. Klik Upload ke Blockchain sekali lagi; aplikasi akan mengambil base fee terbaru dan menghitung ulang max fee secara otomatis.';
                            } else if (lowerMessage.includes('could not coalesce error')) {
                                const nestedMessage = error?.info?.error?.message || error?.error?.message || '';
                                if (String(nestedMessage).toLowerCase().includes('max fee per gas less than block base fee')) {
                                    message = 'Base fee jaringan berubah lebih cepat dari estimasi. Klik Upload ke Blockchain sekali lagi; aplikasi akan menghitung ulang fee otomatis.';
                                }
                            }

                            tampilStatus(message, 'error');

                            if (!blockchainConfig.alreadyRecorded) {
                                btnUpload.disabled = false;
                                btnUpload.style.background = '#16a34a';
                            }
                        }
                    }

                    if (btnConnect) {
                        btnConnect.addEventListener('click', function () {
                            hubungkanWallet().catch(function (error) {
                                tampilStatus(error?.message || 'Gagal menghubungkan MetaMask.', 'error');
                            });
                        });
                    }

                    if (btnCheck) {
                        btnCheck.addEventListener('click', function () {
                            cekStatusContract().catch(function (error) {
                                tampilStatus(error?.message || 'Gagal mengecek smart contract.', 'error');
                            });
                        });
                    }

                    if (btnUpload) {
                        btnUpload.addEventListener('click', uploadKeBlockchain);
                    }
                });
            </script>
        @endif

        <a
            href="{{ route('wali.blockchain.index') }}"
            style="display: inline-block; margin-top: 15px; color: #374151;"
        >
            Kembali
        </a>
    </div>
@endsection
