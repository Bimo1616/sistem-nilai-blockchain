@extends('layouts.dashboard')

@section('title', 'Tambah Penugasan Guru')
@section('page_title', 'Tambah Penugasan Guru')

@section('content')
    <div class="card">
        <h2>Tambah Penugasan Guru Pengampu</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kepsek.pengampu-mapel.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 12px;">
                <label>Kelas Periode</label>
                <select name="id_kelas_periode" required style="width: 100%; padding: 10px;">
                    <option value="">-- Pilih Kelas Periode --</option>
                    @foreach($kelasPeriode as $item)
                        <option value="{{ $item->id_kelas_periode }}" {{ old('id_kelas_periode') == $item->id_kelas_periode ? 'selected' : '' }}>
                            {{ $item->kelas->nama_kelas ?? '-' }} -
                            {{ $item->periodeSemester->tahun_ajaran ?? '-' }} -
                            {{ $item->periodeSemester->semester ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Mata Pelajaran</label>
                <select name="id_mata_pelajaran" required style="width: 100%; padding: 10px;">
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($mataPelajaran as $item)
                        <option value="{{ $item->id_mata_pelajaran }}" {{ old('id_mata_pelajaran') == $item->id_mata_pelajaran ? 'selected' : '' }}>
                            {{ $item->kode_mapel }} - {{ $item->nama_mata_pelajaran }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Guru Mata Pelajaran</label>
                <select name="id_guru" required style="width: 100%; padding: 10px;">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($guru as $item)
                        <option value="{{ $item->id_pengguna }}" {{ old('id_guru') == $item->id_pengguna ? 'selected' : '' }}>
                            {{ $item->nama }} {{ $item->nip ? '- '.$item->nip : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status</label>
                <select name="status_aktif" required style="width: 100%; padding: 10px;">
                    <option value="1" {{ old('status_aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Simpan
            </button>

            <a href="{{ route('kepsek.pengampu-mapel.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>
@endsection