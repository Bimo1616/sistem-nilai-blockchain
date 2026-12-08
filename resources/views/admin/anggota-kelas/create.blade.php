@extends('layouts.dashboard')

@section('title', 'Tambah Anggota Kelas')
@section('page_title', 'Tambah Anggota Kelas')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Tambah Anggota Kelas</h2>

        <p style="color: #6b7280; margin-bottom: 20px;">
            Pilih satu kelas periode, lalu centang beberapa siswa sekaligus.
            Siswa yang sudah terdaftar pada kelas tersebut akan dinonaktifkan otomatis.
        </p>

        @if ($errors->any())
            <div style="
                background: #fee2e2;
                color: #991b1b;
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 15px;
            ">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.anggota-kelas.store') }}"
            method="POST"
            id="form-anggota-kelas"
        >
            @csrf

            <div style="margin-bottom: 16px;">
                <label
                    for="id_kelas_periode"
                    style="display: block; font-weight: 600; margin-bottom: 6px;"
                >
                    Kelas Periode
                </label>

                <select
                    name="id_kelas_periode"
                    id="id_kelas_periode"
                    required
                    style="width: 100%; padding: 10px;"
                >
                    <option value="">-- Pilih Kelas Periode --</option>

                    @foreach ($kelasPeriode as $item)
                        <option
                            value="{{ $item->id_kelas_periode }}"
                            {{
                                (string) old('id_kelas_periode')
                                === (string) $item->id_kelas_periode
                                    ? 'selected'
                                    : ''
                            }}
                        >
                            {{ $item->kelas->nama_kelas ?? '-' }} -
                            {{ $item->periodeSemester->tahun_ajaran ?? '-' }} -
                            {{ $item->periodeSemester->semester ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 12px;
                    flex-wrap: wrap;
                    margin-bottom: 8px;
                ">
                    <label style="font-weight: 600;">
                        Pilih Siswa
                    </label>

                    <div
                        id="jumlah-terpilih"
                        style="
                            background: #eff6ff;
                            color: #1d4ed8;
                            padding: 5px 10px;
                            border-radius: 999px;
                            font-size: 13px;
                            font-weight: 600;
                        "
                    >
                        0 siswa dipilih
                    </div>
                </div>

                <input
                    type="search"
                    id="pencarian-siswa"
                    placeholder="Cari nama atau NIS siswa..."
                    autocomplete="off"
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 10px;
                        margin-bottom: 10px;
                    "
                >

                <div style="
                    display: flex;
                    gap: 8px;
                    flex-wrap: wrap;
                    margin-bottom: 10px;
                ">
                    <button
                        type="button"
                        id="pilih-semua"
                        style="
                            background: #e0e7ff;
                            color: #3730a3;
                            border: 1px solid #c7d2fe;
                            padding: 8px 11px;
                            border-radius: 7px;
                            cursor: pointer;
                        "
                    >
                        Pilih Semua yang Tampil
                    </button>

                    <button
                        type="button"
                        id="batalkan-semua"
                        style="
                            background: #f3f4f6;
                            color: #374151;
                            border: 1px solid #d1d5db;
                            padding: 8px 11px;
                            border-radius: 7px;
                            cursor: pointer;
                        "
                    >
                        Batalkan Semua
                    </button>
                </div>

                <div
                    id="peringatan-pilih-kelas"
                    style="
                        background: #fef3c7;
                        color: #92400e;
                        border: 1px solid #fde68a;
                        padding: 10px;
                        border-radius: 8px;
                        margin-bottom: 10px;
                    "
                >
                    Pilih kelas periode terlebih dahulu agar sistem dapat
                    memeriksa siswa yang sudah terdaftar.
                </div>

                <div
                    id="daftar-siswa"
                    style="
                        border: 1px solid #d1d5db;
                        border-radius: 9px;
                        max-height: 390px;
                        overflow-y: auto;
                        background: #ffffff;
                    "
                >
                    @forelse ($siswa as $item)
                        @php
                            $dipilihSebelumnya = in_array(
                                (string) $item->id_pengguna,
                                array_map('strval', old('id_siswa', [])),
                                true
                            );

                            $teksPencarian = strtolower(
                                trim(
                                    ($item->nama ?? '')
                                    . ' '
                                    . ($item->nis ?? '')
                                )
                            );
                        @endphp

                        <label
                            class="baris-siswa"
                            data-id-siswa="{{ $item->id_pengguna }}"
                            data-pencarian="{{ $teksPencarian }}"
                            style="
                                display: flex;
                                align-items: flex-start;
                                gap: 10px;
                                padding: 11px 13px;
                                border-bottom: 1px solid #f3f4f6;
                                cursor: pointer;
                            "
                        >
                            <input
                                type="checkbox"
                                name="id_siswa[]"
                                value="{{ $item->id_pengguna }}"
                                class="checkbox-siswa"
                                {{ $dipilihSebelumnya ? 'checked' : '' }}
                                disabled
                                style="margin-top: 3px;"
                            >

                            <span style="flex: 1;">
                                <span
                                    class="nama-siswa"
                                    style="display: block; font-weight: 600;"
                                >
                                    {{ $item->nama }}
                                </span>

                                <span style="
                                    display: block;
                                    margin-top: 2px;
                                    color: #6b7280;
                                    font-size: 13px;
                                ">
                                    NIS: {{ $item->nis ?: '-' }}
                                </span>

                                <span
                                    class="status-siswa"
                                    style="
                                        display: none;
                                        margin-top: 5px;
                                        color: #b45309;
                                        font-size: 12px;
                                        font-weight: 600;
                                    "
                                >
                                    Sudah terdaftar pada kelas ini
                                </span>
                            </span>
                        </label>
                    @empty
                        <div style="padding: 15px; color: #6b7280;">
                            Belum ada pengguna siswa aktif.
                        </div>
                    @endforelse

                    <div
                        id="hasil-pencarian-kosong"
                        style="
                            display: none;
                            padding: 15px;
                            color: #6b7280;
                            text-align: center;
                        "
                    >
                        Siswa tidak ditemukan.
                    </div>
                </div>

                <small style="
                    display: block;
                    margin-top: 7px;
                    color: #6b7280;
                ">
                    Centang satu atau beberapa siswa. Gunakan pencarian dan
                    tombol “Pilih Semua yang Tampil” untuk mempercepat proses.
                </small>
            </div>

            <div style="margin-bottom: 18px;">
                <label
                    for="status_anggota"
                    style="display: block; font-weight: 600; margin-bottom: 6px;"
                >
                    Status Anggota
                </label>

                <select
                    name="status_anggota"
                    id="status_anggota"
                    required
                    style="width: 100%; padding: 10px;"
                >
                    <option
                        value="Aktif"
                        {{ old('status_anggota', 'Aktif') === 'Aktif' ? 'selected' : '' }}
                    >
                        Aktif
                    </option>

                    <option
                        value="Pindah"
                        {{ old('status_anggota') === 'Pindah' ? 'selected' : '' }}
                    >
                        Pindah
                    </option>

                    <option
                        value="Keluar"
                        {{ old('status_anggota') === 'Keluar' ? 'selected' : '' }}
                    >
                        Keluar
                    </option>
                </select>
            </div>

            <button
                type="submit"
                id="tombol-simpan"
                style="
                    background: #2563eb;
                    color: white;
                    border: none;
                    padding: 10px 14px;
                    border-radius: 8px;
                    cursor: pointer;
                "
            >
                Simpan Semua Siswa Terpilih
            </button>

            <a
                href="{{ route('admin.anggota-kelas.index') }}"
                style="margin-left: 8px; color: #374151;"
            >
                Kembali
            </a>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kelasSelect = document.getElementById('id_kelas_periode');
            const pencarianInput = document.getElementById('pencarian-siswa');
            const tombolPilihSemua = document.getElementById('pilih-semua');
            const tombolBatalkanSemua = document.getElementById('batalkan-semua');
            const jumlahTerpilih = document.getElementById('jumlah-terpilih');
            const peringatanPilihKelas = document.getElementById('peringatan-pilih-kelas');
            const hasilKosong = document.getElementById('hasil-pencarian-kosong');
            const form = document.getElementById('form-anggota-kelas');

            const barisSiswa = Array.from(
                document.querySelectorAll('.baris-siswa')
            );

            const anggotaTerdaftarPerKelas = @json($anggotaTerdaftarPerKelas);

            function daftarIdSudahTerdaftar() {
                const idKelas = kelasSelect.value;

                if (!idKelas) {
                    return [];
                }

                return (anggotaTerdaftarPerKelas[idKelas] || [])
                    .map(function (idSiswa) {
                        return String(idSiswa);
                    });
            }

            function perbaruiJumlahTerpilih() {
                const jumlah = document.querySelectorAll(
                    '.checkbox-siswa:checked:not(:disabled)'
                ).length;

                jumlahTerpilih.textContent = jumlah + ' siswa dipilih';
            }

            function terapkanStatusKelas() {
                const idKelas = kelasSelect.value;
                const sudahTerdaftar = daftarIdSudahTerdaftar();

                peringatanPilihKelas.style.display = idKelas
                    ? 'none'
                    : 'block';

                barisSiswa.forEach(function (baris) {
                    const checkbox = baris.querySelector('.checkbox-siswa');
                    const status = baris.querySelector('.status-siswa');
                    const idSiswa = String(baris.dataset.idSiswa);
                    const terdaftar = sudahTerdaftar.includes(idSiswa);

                    checkbox.disabled = !idKelas || terdaftar;

                    if (terdaftar) {
                        checkbox.checked = false;
                        status.style.display = 'block';
                        baris.style.background = '#fffbeb';
                        baris.style.cursor = 'not-allowed';
                        baris.style.opacity = '0.72';
                    } else {
                        status.style.display = 'none';
                        baris.style.background = '#ffffff';
                        baris.style.cursor = idKelas ? 'pointer' : 'not-allowed';
                        baris.style.opacity = idKelas ? '1' : '0.65';
                    }
                });

                perbaruiJumlahTerpilih();
            }

            function terapkanPencarian() {
                const kataKunci = pencarianInput.value
                    .trim()
                    .toLowerCase();

                let jumlahTampil = 0;

                barisSiswa.forEach(function (baris) {
                    const cocok = baris.dataset.pencarian.includes(kataKunci);

                    baris.style.display = cocok ? 'flex' : 'none';

                    if (cocok) {
                        jumlahTampil++;
                    }
                });

                hasilKosong.style.display = jumlahTampil === 0
                    ? 'block'
                    : 'none';
            }

            kelasSelect.addEventListener('change', function () {
                /*
                 * Pilihan lama dibersihkan ketika kelas diganti agar siswa
                 * tidak tidak sengaja dimasukkan ke kelas yang berbeda.
                 */
                document.querySelectorAll('.checkbox-siswa').forEach(
                    function (checkbox) {
                        checkbox.checked = false;
                    }
                );

                terapkanStatusKelas();
            });

            pencarianInput.addEventListener('input', terapkanPencarian);

            tombolPilihSemua.addEventListener('click', function () {
                barisSiswa.forEach(function (baris) {
                    const checkbox = baris.querySelector('.checkbox-siswa');
                    const sedangTampil = baris.style.display !== 'none';

                    if (sedangTampil && !checkbox.disabled) {
                        checkbox.checked = true;
                    }
                });

                perbaruiJumlahTerpilih();
            });

            tombolBatalkanSemua.addEventListener('click', function () {
                document.querySelectorAll('.checkbox-siswa').forEach(
                    function (checkbox) {
                        checkbox.checked = false;
                    }
                );

                perbaruiJumlahTerpilih();
            });

            document.querySelectorAll('.checkbox-siswa').forEach(
                function (checkbox) {
                    checkbox.addEventListener('change', perbaruiJumlahTerpilih);
                }
            );

            form.addEventListener('submit', function (event) {
                const jumlah = document.querySelectorAll(
                    '.checkbox-siswa:checked:not(:disabled)'
                ).length;

                if (jumlah === 0) {
                    event.preventDefault();
                    alert('Pilih minimal satu siswa terlebih dahulu.');
                }
            });

            terapkanStatusKelas();
            terapkanPencarian();
        });
    </script>
@endsection
