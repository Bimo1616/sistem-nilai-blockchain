@extends('layouts.dashboard')

@section('title', 'Input Nilai')
@section('page_title', 'Input Nilai Siswa')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Input Nilai dan Capaian Kompetensi</h2>

        <p style="color: #6b7280;">
            Isi nilai setiap siswa beserta Capaian Kompetensi untuk mata pelajaran yang diampu.
        </p>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Kelas:</strong> {{ $pengampuMapel->kelasPeriode->kelas->nama_kelas ?? '-' }}</p>
            <p>
                <strong>Periode:</strong>
                {{ $pengampuMapel->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                -
                {{ $pengampuMapel->kelasPeriode->periodeSemester->semester ?? '-' }}
            </p>
            <p><strong>Mata Pelajaran:</strong> {{ $pengampuMapel->mataPelajaran->nama_mata_pelajaran ?? '-' }}</p>
            <p><strong>Kode:</strong> {{ $pengampuMapel->kode_kelas_mapel }}</p>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if($nilaiTerkunci)
            <div style="background:#e2e8f0;color:#334155;border:1px solid #cbd5e1;padding:12px;border-radius:8px;margin-bottom:15px;">
                <strong>Nilai Terkunci Permanen.</strong> {{ $alasanKunci }}
            </div>
        @else
            <div style="background: #eff6ff; color: #1e3a8a; border: 1px solid #bfdbfe; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                <strong>Petunjuk:</strong>
                <strong>Simpan Draft</strong> masih dapat diedit kembali.
                <strong>Kirim Nilai</strong> adalah pengiriman final: setelah berhasil dikirim, seluruh nilai mata pelajaran ini langsung dikunci dan tidak dapat diedit kembali oleh Guru.
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <strong>Data belum dapat disimpan:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($anggotaKelas->count() === 0)
            <div style="background: #fef3c7; color: #92400e; padding: 12px; border-radius: 8px;">
                Belum ada siswa aktif pada kelas ini. Silakan hubungi Admin untuk mengisi data anggota kelas.
            </div>
        @else
            <form action="{{ route('guru.kelas-mapel.simpan-nilai', $pengampuMapel->id_pengampu_mapel) }}" method="POST" id="form-nilai">
                @csrf

                <div style="overflow-x: auto;">
                    <table style="width: 100%; min-width: 1450px; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f9fafb;">
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 180px;">Nama Siswa</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">Tugas</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">UTS</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">UAS</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">Nilai Akhir</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">Predikat</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px; min-width: 420px;">Capaian Kompetensi</th>
                                <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($anggotaKelas as $anggota)
                                @php
                                    $nilai = $nilaiMapel[$anggota->id_siswa] ?? null;
                                    $status = $nilai->status_nilai ?? 'Belum Diinput';
                                @endphp

                                <tr class="baris-siswa">
                                    <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        {{ $anggota->siswa->nis ?? '-' }}
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        {{ $anggota->siswa->nama ?? '-' }}
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        <input type="number" name="nilai[{{ $anggota->id_siswa }}][nilai_tugas]" value="{{ old('nilai.'.$anggota->id_siswa.'.nilai_tugas', $nilai->nilai_tugas ?? '') }}" min="0" max="100" step="0.01" class="input-nilai nilai-tugas" @disabled($nilaiTerkunci) style="width: 90px; padding: 8px;">
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        <input type="number" name="nilai[{{ $anggota->id_siswa }}][nilai_uts]" value="{{ old('nilai.'.$anggota->id_siswa.'.nilai_uts', $nilai->nilai_uts ?? '') }}" min="0" max="100" step="0.01" class="input-nilai nilai-uts" @disabled($nilaiTerkunci) style="width: 90px; padding: 8px;">
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        <input type="number" name="nilai[{{ $anggota->id_siswa }}][nilai_uas]" value="{{ old('nilai.'.$anggota->id_siswa.'.nilai_uas', $nilai->nilai_uas ?? '') }}" min="0" max="100" step="0.01" class="input-nilai nilai-uas" @disabled($nilaiTerkunci) style="width: 90px; padding: 8px;">
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                        <span class="hasil-nilai-akhir">{{ $nilai->nilai_akhir ?? '-' }}</span>
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                        <span class="hasil-predikat">{{ $nilai->predikat ?? '-' }}</span>
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                        <textarea name="nilai[{{ $anggota->id_siswa }}][deskripsi]" rows="6" maxlength="2000" class="input-deskripsi" @disabled($nilaiTerkunci) placeholder="Contoh: Mencapai kompetensi dengan sangat baik dalam memahami materi. Perlu peningkatan dalam menerapkan materi." style="width: 100%; min-width: 400px; box-sizing: border-box; padding: 9px; resize: vertical; line-height: 1.5;">{{ old('nilai.'.$anggota->id_siswa.'.deskripsi', $nilai->deskripsi ?? '') }}</textarea>
                                        <small style="display: block; margin-top: 5px; color: #6b7280;">
                                            Maksimal 2000 karakter.
                                        </small>
                                    </td>

                                    <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                        @if($status === 'Dikirim')
                                            <span style="display: inline-block; background: #dcfce7; color: #166534; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 600;">Dikirim</span>
                                        @elseif($status === 'Draft')
                                            <span style="display: inline-block; background: #fef3c7; color: #92400e; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 600;">Draft</span>
                                        @else
                                            <span style="display: inline-block; background: #f3f4f6; color: #6b7280; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 600;">Belum Diinput</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 20px;">
                    @if(!$nilaiTerkunci)
                        <button type="submit" name="status_nilai" value="Draft" formnovalidate style="background: #d97706; color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Simpan Draft
                        </button>

                        <button type="submit" name="status_nilai" value="Dikirim" id="tombol-kirim" style="background: #2563eb; color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                            Kirim Nilai
                        </button>
                    @endif

                    <a href="{{ route('guru.kelas-mapel.index') }}" style="color: #374151; margin-left: 4px;">
                        Kembali
                    </a>
                </div>
            </form>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formNilai = document.getElementById('form-nilai');
            const tombolKirim = document.getElementById('tombol-kirim');
            const barisSiswa = document.querySelectorAll('.baris-siswa');

            function hitungPredikat(nilaiAkhir) {
                if (nilaiAkhir >= 85) return 'A';
                if (nilaiAkhir >= 80) return 'B';
                if (nilaiAkhir >= 70) return 'C';
                return 'D';
            }

            function hitungNilaiBaris(baris) {
                const tugas = baris.querySelector('.nilai-tugas').value;
                const uts = baris.querySelector('.nilai-uts').value;
                const uas = baris.querySelector('.nilai-uas').value;
                const hasilNilai = baris.querySelector('.hasil-nilai-akhir');
                const hasilPredikat = baris.querySelector('.hasil-predikat');

                if (tugas === '' || uts === '' || uas === '') {
                    hasilNilai.textContent = '-';
                    hasilPredikat.textContent = '-';
                    return;
                }

                const nilaiAkhir = (
                    (parseFloat(tugas) * 0.30)
                    + (parseFloat(uts) * 0.30)
                    + (parseFloat(uas) * 0.40)
                );

                hasilNilai.textContent = nilaiAkhir.toFixed(2);
                hasilPredikat.textContent = hitungPredikat(nilaiAkhir);
            }

            barisSiswa.forEach(function (baris) {
                baris.querySelectorAll('.input-nilai').forEach(function (input) {
                    input.addEventListener('input', function () {
                        hitungNilaiBaris(baris);
                    });
                });
            });

            if (tombolKirim && formNilai) {
                tombolKirim.addEventListener('click', function (event) {
                    const yakin = window.confirm(
                        'Kirim nilai secara FINAL? Setelah berhasil dikirim, seluruh nilai mata pelajaran ini akan terkunci permanen dan tidak dapat diedit kembali. Pastikan semua data sudah benar.'
                    );

                    if (!yakin) {
                        event.preventDefault();
                    }
                });
            }
        });
    </script>
@endsection
