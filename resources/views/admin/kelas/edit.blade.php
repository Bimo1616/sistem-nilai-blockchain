@extends('layouts.dashboard')

@section('title', 'Edit Kelas')
@section('page_title', 'Edit Kelas')

@section('content')
    <div class="card">
        <h2>Edit Kelas</h2>

        @include('components.alert')

        <form action="{{ route('admin.kelas.update', $kelas->id_kelas) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                       required
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Tingkat</label>
                <select name="tingkat" required class="form-control">
                    <option value="7" {{ old('tingkat', $kelas->tingkat) == '7' ? 'selected' : '' }}>7</option>
                    <option value="8" {{ old('tingkat', $kelas->tingkat) == '8' ? 'selected' : '' }}>8</option>
                    <option value="9" {{ old('tingkat', $kelas->tingkat) == '9' ? 'selected' : '' }}>9</option>
                </select>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan"
                          class="form-control">{{ old('keterangan', $kelas->keterangan) }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status_aktif" required class="form-control">
                    <option value="1" {{ old('status_aktif', $kelas->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $kelas->status_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
@endsection