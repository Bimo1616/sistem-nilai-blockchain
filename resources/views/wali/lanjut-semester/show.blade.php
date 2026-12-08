@extends('layouts.dashboard')

@section('title', 'Lanjut Semester')
@section('page_title', 'Lanjut Semester')

@section('content')
    <div style="max-width:1200px;margin:0 auto;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
            <div>
                <h2 style="margin:0 0 6px;">Lanjut Semester</h2>
                <p style="margin:0;color:#6b7280;">
                    {{ $kelasPeriode->kelas->nama_kelas ?? '-' }} ·
                    {{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} ·
                    {{ $kelasPeriode->periodeSemester->semester ?? '-' }}
                </p>
            </div>
            <a href="{{ route('wali.lanjut-semester.index') }}"
               style="background:#f3f4f6;color:#374151;text-decoration:none;padding:9px 12px;border-radius:8px;font-weight:700;">
                ← Kembali
            </a>
        </div>

        @if(session('success'))
            <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:12px 14px;border-radius:10px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:10px;margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        @if($transisi)
            <div style="background:#eff6ff;border:1px solid #bfdbfe;padding:16px;border-radius:12px;margin-bottom:18px;">
                <h3 style="margin:0 0 6px;color:#1d4ed8;">Lanjut Semester Sudah Difinalisasi</h3>
                <p style="margin:0;color:#1e40af;line-height:1.6;">
                    {{ $transisi->jumlah_siswa }} siswa telah dilanjutkan ke
                    <strong>{{ $transisi->kelasPeriodeTujuan?->kelas?->nama_kelas ?? '-' }}</strong>
                    semester <strong>{{ $transisi->kelasPeriodeTujuan?->periodeSemester?->semester ?? 'Genap' }}</strong>.
                    Data semester Ganjil tetap menjadi arsip dan tidak dihapus.
                </p>
            </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px;margin-bottom:18px;">
            <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:15px;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:5px;">Kelas Asal</div>
                <div style="font-size:18px;font-weight:800;">{{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</div>
                <div style="color:#6b7280;margin-top:4px;">{{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} Ganjil</div>
            </div>
            <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:15px;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:5px;">Periode Tujuan</div>
                <div style="font-size:18px;font-weight:800;">{{ $periodeTujuan?->tahun_ajaran ?? 'Belum tersedia' }}</div>
                <div style="color:#6b7280;margin-top:4px;">Semester Genap</div>
            </div>
            <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:15px;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:5px;">Kelas Tujuan</div>
                <div style="font-size:18px;font-weight:800;">{{ $kelasTujuan?->kelas?->nama_kelas ?? 'Belum tersedia' }}</div>
                <div style="color:#6b7280;margin-top:4px;">
                    Wali: {{ $kelasTujuan?->waliKelas?->nama ?? '-' }}
                </div>
            </div>
            <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:15px;">
                <div style="font-size:12px;color:#6b7280;margin-bottom:5px;">Siswa Asal</div>
                <div style="font-size:18px;font-weight:800;">{{ $siswa->count() }}</div>
                <div style="color:#6b7280;margin-top:4px;">siswa aktif</div>
            </div>
        </div>

        @if(!$periodeTujuan)
            <div style="background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:15px;border-radius:12px;margin-bottom:18px;">
                <strong>Periode tujuan belum ada.</strong><br>
                Admin harus membuat periode <strong>{{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} Genap</strong> terlebih dahulu.
            </div>
        @elseif(!$kelasTujuan)
            <div style="background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:15px;border-radius:12px;margin-bottom:18px;">
                <strong>Kelas tujuan belum ada.</strong><br>
                Admin harus membuat <strong>{{ $kelasPeriode->kelas->nama_kelas ?? '-' }} · {{ $periodeTujuan->tahun_ajaran }} Genap</strong>
                dan menetapkan satu Wali Kelas untuk periode tersebut.
            </div>
        @endif

        @if($konflik->isNotEmpty())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:15px;border-radius:12px;margin-bottom:18px;">
                <strong>{{ $konflik->count() }} konflik keanggotaan ditemukan.</strong>
                <p style="margin:6px 0 8px;">Siswa berikut sudah aktif pada kelas lain di semester Genap. Finalisasi dikunci sampai Admin memperbaikinya.</p>
                <ul style="margin:0;padding-left:20px;">
                    @foreach($konflik->take(10) as $item)
                        <li>
                            {{ $item->siswa->nama ?? ('ID ' . $item->id_siswa) }}
                            — {{ $item->kelasPeriode?->kelas?->nama_kelas ?? '-' }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($kelasTujuan)
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:15px;border-radius:12px;margin-bottom:18px;">
                <strong style="color:#166534;">Ringkasan proses</strong>
                <div style="margin-top:8px;color:#15803d;line-height:1.7;">
                    Sudah berada di kelas tujuan: <strong>{{ $jumlahSudahDiKelasTujuan }}</strong><br>
                    Akan ditambahkan otomatis: <strong>{{ $jumlahAkanDitambahkan }}</strong><br>
                    Konflik: <strong>{{ $konflik->count() }}</strong>
                </div>
            </div>
        @endif

        <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;margin-bottom:18px;">
            <div style="padding:15px 16px;border-bottom:1px solid #e5e7eb;">
                <h3 style="margin:0;">Daftar Siswa</h3>
            </div>
            <div style="overflow-x:auto;max-height:520px;">
                <table style="width:100%;border-collapse:collapse;min-width:680px;">
                    <thead style="background:#f9fafb;position:sticky;top:0;">
                        <tr>
                            <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">No</th>
                            <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">Nama Siswa</th>
                            <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">NIS</th>
                            <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">Status Semester Tujuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $index => $anggota)
                            @php
                                $existing = $keanggotaanPeriodeTujuan->get($anggota->id_siswa, collect());
                                $tepat = $kelasTujuan && $existing->count() === 1
                                    && (int) $existing->first()->id_kelas_periode === (int) $kelasTujuan->id_kelas_periode;
                                $bermasalah = $existing->isNotEmpty() && !$tepat;
                            @endphp
                            <tr>
                                <td style="padding:11px;border-bottom:1px solid #f3f4f6;">{{ $index + 1 }}</td>
                                <td style="padding:11px;border-bottom:1px solid #f3f4f6;font-weight:600;">{{ $anggota->siswa->nama ?? '-' }}</td>
                                <td style="padding:11px;border-bottom:1px solid #f3f4f6;">{{ $anggota->siswa->nis ?? '-' }}</td>
                                <td style="padding:11px;border-bottom:1px solid #f3f4f6;">
                                    @if($bermasalah)
                                        <span style="color:#b91c1c;font-weight:700;">Konflik: {{ $existing->first()?->kelasPeriode?->kelas?->nama_kelas ?? '-' }}</span>
                                    @elseif($tepat)
                                        <span style="color:#1d4ed8;font-weight:700;">Sudah di {{ $kelasTujuan->kelas->nama_kelas }}</span>
                                    @elseif($kelasTujuan)
                                        <span style="color:#166534;">Siap → {{ $kelasTujuan->kelas->nama_kelas }}</span>
                                    @else
                                        <span style="color:#9ca3af;">Menunggu kelas tujuan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding:24px;text-align:center;color:#6b7280;">Tidak ada siswa aktif pada kelas asal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(!$transisi)
            <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;padding:16px;">
                <h3 style="margin:0 0 8px;">Finalisasi Lanjut Semester</h3>
                <p style="margin:0 0 14px;color:#6b7280;line-height:1.6;">
                    Finalisasi akan menambahkan seluruh siswa ke kelas yang sama pada semester Genap dalam satu transaksi database.
                    Data kelas semester Ganjil tidak dihapus dan tetap menjadi arsip.
                </p>
                <form method="POST" action="{{ route('wali.lanjut-semester.finalisasi', $kelasPeriode->id_kelas_periode) }}"
                      onsubmit="return confirm('Finalisasi lanjut semester? Setelah berhasil, proses ini tidak dapat diulang.');">
                    @csrf
                    <button type="submit"
                            @disabled(!$bolehFinalisasi)
                            style="border:0;border-radius:9px;padding:11px 15px;font-weight:800;color:white;background:{{ $bolehFinalisasi ? '#16a34a' : '#9ca3af' }};cursor:{{ $bolehFinalisasi ? 'pointer' : 'not-allowed' }};">
                        Finalisasi Lanjut Semester
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
