@extends('layouts.dashboard')

@section('title', 'Edit Periode Semester')
@section('page_title', 'Edit Periode Semester')

@section('content')
    <div class="card">
        <h2>Edit Periode Semester</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.periode-semester.update', $periodeSemester->id_periode_semester) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label>Tahun Ajaran</label>
                <input type="text"
                       name="tahun_ajaran"
                       value="{{ old('tahun_ajaran', $periodeSemester->tahun_ajaran) }}"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Semester</label>
                <select name="semester" required style="width: 100%; padding: 10px;">
                    <option value="Ganjil" {{ old('semester', $periodeSemester->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester', $periodeSemester->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       value="{{ old('tanggal_mulai', optional($periodeSemester->tanggal_mulai)->format('Y-m-d')) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       value="{{ old('tanggal_selesai', optional($periodeSemester->tanggal_selesai)->format('Y-m-d')) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status</label>
                <select name="status_aktif" required style="width: 100%; padding: 10px;">
                    <option value="1" {{ old('status_aktif', $periodeSemester->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $periodeSemester->status_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                <small>Jika periode ini dibuat aktif, periode lain otomatis menjadi tidak aktif.</small>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Update
            </button>

            <a href="{{ route('admin.periode-semester.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>
@endsection