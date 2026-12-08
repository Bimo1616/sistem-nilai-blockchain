@extends('layouts.dashboard')

@section('title', 'Edit Kelas Periode')
@section('page_title', 'Edit Kelas Periode')

@section('content')
    <div class="card">
        <h2>Edit Kelas Periode</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kelas-periode.update', $kelasPeriode->id_kelas_periode) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label>Kelas</label>
                <select name="id_kelas" required style="width: 100%; padding: 10px;">
                    @foreach($kelas as $item)
                        <option value="{{ $item->id_kelas }}" {{ old('id_kelas', $kelasPeriode->id_kelas) == $item->id_kelas ? 'selected' : '' }}>
                            {{ $item->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Periode Semester</label>
                <select name="id_periode_semester" id="id_periode_semester" required style="width: 100%; padding: 10px;">
                    @foreach($periodeSemester as $item)
                        <option value="{{ $item->id_periode_semester }}" {{ old('id_periode_semester', $kelasPeriode->id_periode_semester) == $item->id_periode_semester ? 'selected' : '' }}>
                            {{ $item->tahun_ajaran }} - {{ $item->semester }}
                            {{ $item->status_aktif ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Wali Kelas</label>
                <select name="id_wali_kelas" id="id_wali_kelas" required style="width: 100%; padding: 10px;">
                    @foreach($waliKelas as $item)
                        <option data-wali-id="{{ $item->id_pengguna }}" value="{{ $item->id_pengguna }}" {{ old('id_wali_kelas', $kelasPeriode->id_wali_kelas) == $item->id_pengguna ? 'selected' : '' }}>
                            {{ $item->nama }} {{ $item->nip ? '- '.$item->nip : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Kode Kelas Periode</label>
                <input type="text"
                       value="{{ $kelasPeriode->kode_kelas_periode }}"
                       disabled
                       style="width: 100%; padding: 10px; background: #f3f4f6;">
                <small>Kode akan dibuat otomatis oleh sistem.</small>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status</label>
                <select name="status_aktif" required style="width: 100%; padding: 10px;">
                    <option value="1" {{ old('status_aktif', $kelasPeriode->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $kelasPeriode->status_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Update
            </button>

            <a href="{{ route('admin.kelas-periode.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const periodeSelect = document.getElementById('id_periode_semester');
            const waliSelect = document.getElementById('id_wali_kelas');
            const dipakai = @json($waliDipakaiPerPeriode);

            function perbaruiWaliTersedia() {
                const periode = String(periodeSelect.value || '');
                const waliTerpakai = new Set((dipakai[periode] || dipakai[Number(periode)] || []).map(Number));

                Array.from(waliSelect.options).forEach(function (option) {
                    if (!option.dataset.waliId) {
                        return;
                    }

                    const idWali = Number(option.dataset.waliId);
                    const sedangDipilih = option.selected;
                    option.disabled = waliTerpakai.has(idWali) && !sedangDipilih;

                    const namaAsli = option.dataset.namaAsli || option.textContent.replace(/\s+\(sudah dipakai pada periode ini\)$/i, '');
                    option.dataset.namaAsli = namaAsli;
                    option.textContent = option.disabled
                        ? namaAsli + ' (sudah dipakai pada periode ini)'
                        : namaAsli;
                });
            }

            periodeSelect.addEventListener('change', function () {
                const current = waliSelect.value;
                waliSelect.value = '';
                perbaruiWaliTersedia();

                if (current) {
                    const option = waliSelect.querySelector('option[value="' + current + '"]');
                    if (option && !option.disabled) {
                        waliSelect.value = current;
                    }
                }
            });

            perbaruiWaliTersedia();
        });
    </script>
@endsection