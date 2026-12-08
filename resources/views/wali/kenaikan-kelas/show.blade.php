@extends('layouts.dashboard')

@section('title', 'Draft Kenaikan Kelas')
@section('page_title', 'Draft Kenaikan Kelas')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap;margin-bottom:18px;">
            <div>
                <h2 style="margin:0 0 6px;">Pembagian Kenaikan Kelas</h2>
                <p style="margin:0;color:#64748b;">
                    {{ $kelasPeriode->kelas->nama_kelas ?? '-' }} ·
                    {{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} ·
                    {{ $kelasPeriode->periodeSemester->semester ?? '-' }}
                </p>
            </div>
            <a href="{{ route('wali.kenaikan-kelas.index') }}"
               style="background:#475569;color:white;padding:9px 12px;border-radius:8px;text-decoration:none;">
                Kembali
            </a>
        </div>

        @if(session('success'))
            <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:9px;margin-bottom:15px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:9px;margin-bottom:15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div style="background:#f8fafc;border:1px solid #cbd5e1;padding:12px;border-radius:9px;margin-bottom:18px;color:#475569;">
            <strong>Status kelas asal:</strong>
            <span style="background:#e2e8f0;color:#334155;padding:4px 8px;border-radius:999px;font-size:12px;font-weight:700;">
                {{ $kelasPeriode->status_siklus ?? 'Aktif' }}
                @if($kelasPeriode->jenis_arsip)
                    · {{ $kelasPeriode->jenis_arsip }}
                @endif
            </span>
            <div style="margin-top:6px;font-size:13px;">
                Kelas asal tetap disimpan sebagai histori. Finalisasi hanya menambahkan keanggotaan siswa ke kelas periode berikutnya; data rapor, IPFS, blockchain, dan wali kelas lama tidak dihapus.
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;margin-bottom:18px;">
            <div style="border:1px solid #bfdbfe;background:#eff6ff;padding:13px;border-radius:10px;">
                <div style="font-size:12px;color:#1e40af;">Kelas Asal</div>
                <strong>{{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</strong>
            </div>
            <div style="border:1px solid #c7d2fe;background:#eef2ff;padding:13px;border-radius:10px;">
                <div style="font-size:12px;color:#4338ca;">Periode Tujuan</div>
                <strong>
                    @if($periodeTujuan)
                        {{ $periodeTujuan->tahun_ajaran }} - {{ $periodeTujuan->semester }}
                    @else
                        Belum tersedia
                    @endif
                </strong>
            </div>
            <div style="border:1px solid #bbf7d0;background:#f0fdf4;padding:13px;border-radius:10px;">
                <div style="font-size:12px;color:#166534;">Sudah Dipilih</div>
                <strong>{{ $jumlahTerpilih }} / {{ $siswa->count() }} siswa</strong>
            </div>
            <div style="border:1px solid #fed7aa;background:#fff7ed;padding:13px;border-radius:10px;">
                <div style="font-size:12px;color:#9a3412;">Belum Dipilih</div>
                <strong>{{ $jumlahBelumTerpilih }} siswa</strong>
            </div>
            <div style="border:1px solid {{ $jumlahKonflik > 0 ? '#fecaca' : '#bbf7d0' }};background:{{ $jumlahKonflik > 0 ? '#fef2f2' : '#f0fdf4' }};padding:13px;border-radius:10px;">
                <div style="font-size:12px;color:{{ $jumlahKonflik > 0 ? '#b91c1c' : '#166534' }};">Konflik Periode Tujuan</div>
                <strong>{{ $jumlahKonflik }} siswa</strong>
            </div>
        </div>

        @if(!$periodeTujuan)
            <div style="background:#fef3c7;color:#92400e;padding:13px;border-radius:9px;margin-bottom:18px;">
                Periode semester Ganjil tahun ajaran berikutnya belum dibuat. Admin harus membuat periode berikutnya terlebih dahulu.
            </div>
        @elseif($kelasTujuan->isEmpty())
            <div style="background:#fef3c7;color:#92400e;padding:13px;border-radius:9px;margin-bottom:18px;">
                Belum ada Kelas Periode tingkat {{ $tingkatTujuan }} untuk {{ $periodeTujuan->tahun_ajaran }} - {{ $periodeTujuan->semester }}.
                Admin harus menyiapkan kelas seperti {{ $tingkatTujuan }}A, {{ $tingkatTujuan }}B, dan seterusnya sebelum draft dapat diselesaikan.
            </div>
        @endif

        @if($jumlahKonflik > 0 && !$sudahFinal)
            <div style="background:#fee2e2;color:#991b1b;padding:13px;border-radius:9px;margin-bottom:18px;">
                <strong>Ada {{ $jumlahKonflik }} konflik keanggotaan.</strong>
                Siswa tersebut sudah aktif di kelas lain pada periode tujuan, tetapi draft memilih kelas yang berbeda. Finalisasi dikunci sampai konflik diselesaikan. Sesuaikan pilihan draft dengan kelas yang sudah ada atau minta Admin memperbaiki keanggotaan periode tujuan.
            </div>
        @endif

        @if($kelasTujuan->isNotEmpty())
            <div style="border:1px solid #e2e8f0;background:#f8fafc;padding:14px;border-radius:10px;margin-bottom:18px;">
                <h3 style="margin:0 0 10px;">Ringkasan Pembagian</h3>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    @foreach($ringkasanTujuan as $ringkasan)
                        <span style="background:white;border:1px solid #cbd5e1;padding:7px 10px;border-radius:999px;">
                            <strong>{{ $ringkasan['kelas']->kelas->nama_kelas ?? '-' }}</strong>: {{ $ringkasan['jumlah'] }} siswa
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if($sudahFinal)
            <div style="background:#dcfce7;color:#166534;padding:14px;border-radius:10px;margin-bottom:18px;font-weight:700;">
                Kenaikan kelas sudah difinalisasi. Penempatan siswa telah masuk ke Data Anggota Kelas periode berikutnya dan kelas asal menjadi Arsip Kenaikan Kelas. Data tidak dapat diubah dari halaman ini.
            </div>
        @endif

        <form action="{{ route('wali.kenaikan-kelas.simpan-draft', $kelasPeriode->id_kelas_periode) }}" method="POST">
            @csrf

            <div style="overflow-x:auto;">
                <table style="width:100%;min-width:980px;border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="border:1px solid #e2e8f0;padding:10px;width:60px;">No</th>
                            <th style="border:1px solid #e2e8f0;padding:10px;">NIS</th>
                            <th style="border:1px solid #e2e8f0;padding:10px;">Nama Siswa</th>
                            <th style="border:1px solid #e2e8f0;padding:10px;min-width:280px;">Kelas Tujuan</th>
                            <th style="border:1px solid #e2e8f0;padding:10px;min-width:180px;">Sudah Ada di Periode Tujuan</th>
                            <th style="border:1px solid #e2e8f0;padding:10px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $anggota)
                            @php
                                $itemDraft = $draft->get($anggota->id_siswa);
                                $terpilih = old('penempatan.' . $anggota->id_siswa, $itemDraft?->id_kelas_periode_tujuan);
                                $keanggotaanAda = $keanggotaanPeriodeTujuan->get($anggota->id_siswa, collect());
                                $adaKonflik = $konflikPenempatan->has($anggota->id_siswa);
                                $namaKelasSudahAda = $keanggotaanAda
                                    ->map(fn($item) => $item->kelasPeriode?->kelas?->nama_kelas ?? '-')
                                    ->unique()
                                    ->implode(', ');
                            @endphp
                            <tr style="background:{{ $adaKonflik ? '#fff7f7' : 'white' }};">
                                <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">{{ $loop->iteration }}</td>
                                <td style="border:1px solid #e2e8f0;padding:10px;">{{ $anggota->siswa->nis ?? '-' }}</td>
                                <td style="border:1px solid #e2e8f0;padding:10px;"><strong>{{ $anggota->siswa->nama ?? '-' }}</strong></td>
                                <td style="border:1px solid #e2e8f0;padding:10px;">
                                    @if($sudahFinal)
                                        <strong>{{ $itemDraft?->kelasPeriodeTujuan?->kelas?->nama_kelas ?? '-' }}</strong>
                                    @else
                                        <select name="penempatan[{{ $anggota->id_siswa }}]"
                                                style="width:100%;padding:9px;border:1px solid {{ $adaKonflik ? '#ef4444' : '#cbd5e1' }};border-radius:7px;background:white;"
                                                {{ $kelasTujuan->isEmpty() ? 'disabled' : '' }}>
                                            <option value="">-- Belum dipilih --</option>
                                            @foreach($kelasTujuan as $tujuan)
                                                <option value="{{ $tujuan->id_kelas_periode }}" @selected((string) $terpilih === (string) $tujuan->id_kelas_periode)>
                                                    {{ $tujuan->kelas->nama_kelas ?? '-' }}
                                                    @if($tujuan->waliKelas)
                                                        - Wali: {{ $tujuan->waliKelas->nama }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </td>
                                <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">
                                    @if($keanggotaanAda->isEmpty())
                                        <span style="color:#94a3b8;">Belum ada</span>
                                    @elseif($adaKonflik)
                                        <span style="background:#fee2e2;color:#991b1b;padding:5px 8px;border-radius:999px;font-weight:700;">
                                            Konflik: {{ $namaKelasSudahAda }}
                                        </span>
                                    @else
                                        <span style="background:#dcfce7;color:#166534;padding:5px 8px;border-radius:999px;font-weight:700;">
                                            {{ $namaKelasSudahAda }}
                                        </span>
                                    @endif
                                </td>
                                <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">
                                    @if($itemDraft?->status_proses === 'Difinalisasi')
                                        <span style="background:#dcfce7;color:#166534;padding:5px 8px;border-radius:999px;font-weight:700;">Final</span>
                                    @elseif($adaKonflik)
                                        <span style="background:#fee2e2;color:#991b1b;padding:5px 8px;border-radius:999px;font-weight:700;">Konflik</span>
                                    @elseif($itemDraft && filled($itemDraft->id_kelas_periode_tujuan))
                                        <span style="background:#fef3c7;color:#92400e;padding:5px 8px;border-radius:999px;font-weight:700;">Draft</span>
                                    @else
                                        <span style="background:#f1f5f9;color:#64748b;padding:5px 8px;border-radius:999px;">Belum</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="border:1px solid #e2e8f0;padding:16px;text-align:center;">Tidak ada siswa aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(!$sudahFinal)
                <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap;margin-top:16px;">
                    <div style="color:#64748b;max-width:700px;">
                        Simpan Draft boleh dilakukan walaupun belum semua siswa dipilih. Setiap siswa hanya mempunyai satu pilihan kelas tujuan. Finalisasi baru aktif setelah <strong>seluruh {{ $siswa->count() }} siswa</strong> mendapat kelas tujuan dan tidak ada konflik keanggotaan.
                    </div>
                    <button type="submit"
                            {{ $kelasTujuan->isEmpty() ? 'disabled' : '' }}
                            style="background:{{ $kelasTujuan->isEmpty() ? '#94a3b8' : '#2563eb' }};color:white;border:none;padding:10px 14px;border-radius:8px;cursor:{{ $kelasTujuan->isEmpty() ? 'not-allowed' : 'pointer' }};font-weight:700;">
                        Simpan Draft
                    </button>
                </div>
            @endif
        </form>

        @if(!$sudahFinal)
            <div style="margin-top:20px;border-top:1px solid #e2e8f0;padding-top:18px;">
                <form action="{{ route('wali.kenaikan-kelas.finalisasi', $kelasPeriode->id_kelas_periode) }}"
                      method="POST"
                      onsubmit="return confirm('Finalisasi kenaikan kelas? Setelah final, seluruh siswa akan dimasukkan ke kelas tujuan dan pembagian tidak dapat diubah lagi.')">
                    @csrf
                    <button type="submit"
                            @if(!$bolehFinalisasi) disabled @endif
                            style="background:{{ $bolehFinalisasi ? '#16a34a' : '#94a3b8' }};color:white;border:none;padding:11px 16px;border-radius:8px;cursor:{{ $bolehFinalisasi ? 'pointer' : 'not-allowed' }};font-weight:800;">
                        Finalisasi & Naikkan Semua Siswa
                    </button>
                    @if(!$semuaTerpilih)
                        <span style="margin-left:10px;color:#b45309;">Masih ada {{ $jumlahBelumTerpilih }} siswa yang belum mendapat kelas tujuan.</span>
                    @elseif($jumlahKonflik > 0)
                        <span style="margin-left:10px;color:#b91c1c;">Selesaikan {{ $jumlahKonflik }} konflik keanggotaan terlebih dahulu.</span>
                    @endif
                </form>
            </div>
        @endif
    </div>
@endsection
