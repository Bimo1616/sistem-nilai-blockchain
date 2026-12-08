@extends('layouts.dashboard')

@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')

@section('content')
    <div class="card">
        <h2>Edit Pengguna</h2>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pengguna.update', $pengguna->id_pengguna) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 12px;">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username', $pengguna->username) }}" required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $pengguna->email) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Password Baru</label>
                <input type="password" name="password"
                       style="width: 100%; padding: 10px;">
                <small>Kosongkan jika tidak ingin mengganti password.</small>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Role</label>
                <select name="role" required style="width: 100%; padding: 10px;">
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ old('role', $pengguna->role) == $role ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>NIS</label>
                <input type="text" name="nis" value="{{ old('nis', $pengguna->nis) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $pengguna->nip) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" style="width: 100%; padding: 10px;">
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $pengguna->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $pengguna->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;">
                <label>No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}"
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Alamat</label>
                <textarea name="alamat" style="width: 100%; padding: 10px;">{{ old('alamat', $pengguna->alamat) }}</textarea>
            </div>

            <div style="margin-bottom: 12px;">
                <label>Status</label>
                <select name="status_pengguna" required style="width: 100%; padding: 10px;">
                    <option value="Aktif" {{ old('status_pengguna', $pengguna->status_pengguna) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status_pengguna', $pengguna->status_pengguna) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Update
            </button>

            <a href="{{ route('admin.pengguna.index') }}"
               style="margin-left: 8px; color: #374151;">
                Kembali
            </a>
        </form>
    </div>
@endsection