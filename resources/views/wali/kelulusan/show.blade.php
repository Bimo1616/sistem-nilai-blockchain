@extends('layouts.dashboard')

@section('title', 'Proses Kelulusan')
@section('page_title', 'Proses Kelulusan')

@section('content')
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
            <div>
                <h2 style="margin:0 0 6px;">Kelulusan {{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</h2>
                <p style="margin:0;color:#64748b;">{{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} · Semester {{ $kelasPeriode->periodeSemester->semester ?? '-' }}</p>
            </div>
            <a href="{{ route('wali.kelulusan.index') }}" style="background:#e2e8f0;color:#334155;text-decoration:none;padding:9px 12px;border-radius:8px;font-weight:700;">← Kembali</a>
        </div>

        @if(session('success'))
            <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:12px 14px;border-radius:10px;margin-bottom:16px;">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:10px;margin-bottom:16px;">{{ $errors->first() }}</div>
        @endif

        @if($sudahFinal)
            <div style="background:#eff6ff;border:1px solid #bfdbfe;padding:16px;border-radius:12px;margin-bottom:18px;">
                <h3 style="margin:0 0 6px;color:#1d4ed8;">Kelulusan Sudah Difinalisasi</h3>
                <p style="margin:0;color:#1e40af;line-height:1.6;">Data sudah dikunci. Tidak ada kelas 10 yang dibuat. Kelas 9 tetap menjadi Arsip Kelulusan dan seluruh rapor, IPFS, serta bukti blockchain tetap tersimpan.</p>
            </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:18px;">
            <div style="background:white;border:1px solid #e5e7eb;border-radius:12px;padding:14px;"><div style="font-size:12px;color:#6b7280;">Total Siswa</div><div style="font-size:24px;font-weight:800;margin-top:4px;">{{ $siswa->count() }}</div></div>
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:14px;"><div style="font-size:12px;color:#166534;">Lulus</div><div style="font-size:24px;font-weight:800;color:#166534;margin-top:4px;">{{ $jumlahLulus }}</div></div>
            <div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:12px;padding:14px;"><div style="font-size:12px;color:#9a3412;">Pindah</div><div style="font-size:24px;font-weight:800;color:#9a3412;margin-top:4px;">{{ $jumlahPindah }}</div></div>
            <div style="background:{{ $jumlahBelumDiproses === 0 ? '#f0fdf4' : '#fef2f2' }};border:1px solid {{ $jumlahBelumDiproses === 0 ? '#bbf7d0' : '#fecaca' }};border-radius:12px;padding:14px;"><div style="font-size:12px;color:{{ $jumlahBelumDiproses === 0 ? '#166534' : '#991b1b' }};">Belum Diproses</div><div style="font-size:24px;font-weight:800;color:{{ $jumlahBelumDiproses === 0 ? '#166534' : '#991b1b' }};margin-top:4px;">{{ $jumlahBelumDiproses }}</div></div>
        </div>

        @if($konflikStatusAkademik->isNotEmpty())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:15px;border-radius:12px;margin-bottom:18px;">
                <strong>Konflik status akademik ditemukan.</strong>
                <p style="margin:6px 0 8px;">Finalisasi dikunci sampai data berikut diperbaiki:</p>
                <ul style="margin:0;padding-left:20px;">
                    @foreach($konflikStatusAkademik as $anggota)
                        <li>{{ $anggota->siswa->nama ?? ('ID ' . $anggota->id_siswa) }} — status saat ini: {{ $anggota->siswa->status_akademik ?? '-' }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('wali.kelulusan.simpan-draft', $kelasPeriode->id_kelas_periode) }}">
            @csrf
            <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;margin-bottom:18px;">
                <div style="padding:15px 16px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                    <div><h3 style="margin:0 0 4px;">Daftar Siswa</h3><div style="color:#6b7280;font-size:13px;">Pilih Lulus atau Pindah untuk setiap siswa.</div></div>
                    <div style="color:#475569;font-size:13px;">Diproses: <strong>{{ $jumlahDiproses }}/{{ $siswa->count() }}</strong></div>
                </div>
                <div style="overflow-x:auto;max-height:580px;">
                    <table style="width:100%;border-collapse:collapse;min-width:760px;">
                        <thead style="background:#f9fafb;position:sticky;top:0;z-index:1;">
                            <tr>
                                <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">No</th>
                                <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">Nama Siswa</th>
                                <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">NIS</th>
                                <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">Status Akademik</th>
                                <th style="padding:11px;text-align:left;border-bottom:1px solid #e5e7eb;">Keputusan Kelulusan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($siswa as $index => $anggota)
                                @php
                                    $item = $proses->get($anggota->id_siswa);
                                    $nilai = old('kelulusan.' . $anggota->id_siswa, $item?->status_kenaikan);
                                @endphp
                                <tr>
                                    <td style="padding:11px;border-bottom:1px solid #f3f4f6;">{{ $index + 1 }}</td>
                                    <td style="padding:11px;border-bottom:1px solid #f3f4f6;font-weight:600;">{{ $anggota->siswa->nama ?? '-' }}</td>
                                    <td style="padding:11px;border-bottom:1px solid #f3f4f6;">{{ $anggota->siswa->nis ?? '-' }}</td>
                                    <td style="padding:11px;border-bottom:1px solid #f3f4f6;"><span style="color:#475569;">{{ $anggota->siswa->status_akademik ?? 'Aktif' }}</span></td>
                                    <td style="padding:11px;border-bottom:1px solid #f3f4f6;">
                                        @if($sudahFinal)
                                            @if($item?->status_kenaikan === 'Lulus')
                                                <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:999px;font-weight:700;">Lulus</span>
                                            @else
                                                <span style="background:#ffedd5;color:#9a3412;padding:5px 9px;border-radius:999px;font-weight:700;">Pindah</span>
                                            @endif
                                        @else
                                            <select name="kelulusan[{{ $anggota->id_siswa }}]" style="width:100%;max-width:220px;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;background:white;">
                                                <option value="">-- Belum dipilih --</option>
                                                <option value="Lulus" @selected($nilai === 'Lulus')>Lulus</option>
                                                <option value="Pindah" @selected($nilai === 'Pindah')>Pindah</option>
                                            </select>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="padding:24px;text-align:center;color:#6b7280;">Tidak ada siswa aktif pada kelas ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(!$sudahFinal)
                <div style="display:flex;justify-content:flex-end;margin-bottom:18px;">
                    <button type="submit" style="border:0;border-radius:9px;padding:11px 15px;font-weight:800;color:white;background:#2563eb;cursor:pointer;">Simpan Draft Kelulusan</button>
                </div>
            @endif
        </form>

        @if(!$sudahFinal)
            <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;padding:16px;">
                <h3 style="margin:0 0 8px;">Finalisasi Kelulusan</h3>
                <p style="margin:0 0 12px;color:#6b7280;line-height:1.6;">Finalisasi hanya aktif setelah 100% siswa memiliki status. Setelah final, keputusan dikunci, siswa tidak dibuatkan kelas tujuan, dan kelas 9 menjadi Arsip Kelulusan.</p>
                @if(!$semuaDiproses)
                    <div style="background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;padding:10px 12px;border-radius:9px;margin-bottom:12px;">Masih ada <strong>{{ $jumlahBelumDiproses }}</strong> siswa yang belum diberi keputusan.</div>
                @endif
                <form method="POST" action="{{ route('wali.kelulusan.finalisasi', $kelasPeriode->id_kelas_periode) }}" onsubmit="return confirm('Finalisasi kelulusan kelas 9? Setelah berhasil, keputusan seluruh siswa akan dikunci dan tidak dapat diedit lagi.');">
                    @csrf
                    <button type="submit" @disabled(!$bolehFinalisasi) style="border:0;border-radius:9px;padding:11px 15px;font-weight:800;color:white;background:{{ $bolehFinalisasi ? '#7c3aed' : '#9ca3af' }};cursor:{{ $bolehFinalisasi ? 'pointer' : 'not-allowed' }};">Finalisasi Kelulusan</button>
                </form>
            </div>
        @endif
    </div>
@endsection
