@extends('layouts.dashboard')

@section('title', 'Tambah Kelas')
@section('page_title', 'Tambah Kelas')

@section('content')
    <div class="card">
        <h2>Tambah Kelas</h2>

        @include('components.alert')

        <form action="{{ route('admin.kelas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       value="{{ old('nama_kelas') }}"
                       placeholder="Contoh: 7A"
                       required
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Tingkat</label>
                <select name="tingkat" required class="form-control">
                    <option value="">-- Pilih Tingkat --</option>
                    <option value="7" {{ old('tingkat') == '7' ? 'selected' : '' }}>7</option>
                    <option value="8" {{ old('tingkat') == '8' ? 'selected' : '' }}>8</option>
                    <option value="9" {{ old('tingkat') == '9' ? 'selected' : '' }}>9</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          placeholder="Opsional">{{ old('keterangan') }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status_aktif" required class="form-control">
                    <option value="1" {{ old('status_aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
@endsection