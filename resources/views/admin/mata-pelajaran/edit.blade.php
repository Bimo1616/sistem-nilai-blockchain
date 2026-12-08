@extends('layouts.dashboard')

@section('title', 'Edit Mata Pelajaran')
@section('page_title', 'Edit Mata Pelajaran')

@section('content')
    <div class="card">
        <h2>Edit Mata Pelajaran</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.mata-pelajaran.update', $mataPelajaran->id_mata_pelajaran) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label>Kode Mata Pelajaran</label>
                <input type="text"
                       name="kode_mapel"
                       value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Nama Mata Pelajaran</label>
                <input type="text"
                       name="nama_mata_pelajaran"
                       value="{{ old('nama_mata_pelajaran', $mataPelajaran->nama_mata_pelajaran) }}"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Kelompok Mata Pelajaran</label>
                <input type="text"
                       name="kelompok_mapel"
                       value="{{ old('kelompok_mapel', $mataPelajaran->kelompok_mapel) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>KKM</label>
                <input type="number"
                       name="kkm"
                       value="{{ old('kkm', $mataPelajaran->kkm) }}"
                       min="0"
                       max="100"
                       step="0.01"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status</label>
                <select name="status_aktif" required style="width: 100%; padding: 10px;">
                    <option value="1" {{ old('status_aktif', $mataPelajaran->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $mataPelajaran->status_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Update
            </button>

            <a href="{{ route('admin.mata-pelajaran.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>
@endsection