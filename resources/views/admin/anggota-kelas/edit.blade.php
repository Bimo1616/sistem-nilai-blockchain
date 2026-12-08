@extends('layouts.dashboard')

@section('title', 'Edit Anggota Kelas')
@section('page_title', 'Edit Anggota Kelas')

@section('content')
    <div class="card">
        <h2>Edit Anggota Kelas</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.anggota-kelas.update', $anggotaKelas->id_anggota_kelas) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label>Kelas Periode</label>
                <select name="id_kelas_periode" required style="width: 100%; padding: 10px;">
                    @foreach($kelasPeriode as $item)
                        <option value="{{ $item->id_kelas_periode }}" {{ old('id_kelas_periode', $anggotaKelas->id_kelas_periode) == $item->id_kelas_periode ? 'selected' : '' }}>
                            {{ $item->kelas->nama_kelas ?? '-' }} -
                            {{ $item->periodeSemester->tahun_ajaran ?? '-' }} -
                            {{ $item->periodeSemester->semester ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Siswa</label>
                <select name="id_siswa" required style="width: 100%; padding: 10px;">
                    @foreach($siswa as $item)
                        <option value="{{ $item->id_pengguna }}" {{ old('id_siswa', $anggotaKelas->id_siswa) == $item->id_pengguna ? 'selected' : '' }}>
                            {{ $item->nama }} {{ $item->nis ? '- '.$item->nis : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status Anggota</label>
                <select name="status_anggota" required style="width: 100%; padding: 10px;">
                    <option value="Aktif" {{ old('status_anggota', $anggotaKelas->status_anggota) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Pindah" {{ old('status_anggota', $anggotaKelas->status_anggota) == 'Pindah' ? 'selected' : '' }}>Pindah</option>
                    <option value="Keluar" {{ old('status_anggota', $anggotaKelas->status_anggota) == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Update
            </button>

            <a href="{{ route('admin.anggota-kelas.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>
@endsection