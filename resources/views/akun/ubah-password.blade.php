@extends('layouts.dashboard')

@section('title', 'Ubah Password')
@section('page_title', 'Ubah Password')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Ubah Password</h2>

        <p style="color: #6b7280;">
            Gunakan halaman ini untuk mengganti password akun Anda.
        </p>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('akun.update-password') }}" method="POST">
            @csrf

            <div style="margin-bottom: 12px;">
                <label>Password Lama</label>
                <input type="password"
                       name="password_lama"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Password Baru</label>
                <input type="password"
                       name="password_baru"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <div style="margin-bottom: 12px;">
                <label>Konfirmasi Password Baru</label>
                <input type="password"
                       name="password_baru_confirmation"
                       required
                       style="width: 100%; padding: 10px;">
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Simpan Password
            </button>
        </form>
    </div>
@endsection