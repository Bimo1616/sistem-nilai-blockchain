<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::orderBy('role')
            ->orderBy('nama')
            ->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        $roles = [
            'Admin',
            'Guru Mata Pelajaran',
            'Kurikulum',
            'Kepala Sekolah',
            'Wali Kelas',
            'Siswa',
        ];

        return view('admin.pengguna.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'email' => ['nullable', 'email', 'max:100', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => [
                'required',
                Rule::in([
                    'Admin',
                    'Guru Mata Pelajaran',
                    'Kurikulum',
                    'Kepala Sekolah',
                    'Wali Kelas',
                    'Siswa',
                ]),
            ],
            'nis' => ['nullable', 'string', 'max:30', 'unique:pengguna,nis'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:pengguna,nip'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status_pengguna' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        Pengguna::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nis' => $request->nis,
            'nip' => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_pengguna' => $request->status_pengguna,
            'status_akademik' => $request->role === 'Siswa' ? 'Aktif' : null,
            'wajib_ganti_password' => true,
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function edit(Pengguna $pengguna)
    {
        $roles = [
            'Admin',
            'Guru Mata Pelajaran',
            'Kurikulum',
            'Kepala Sekolah',
            'Wali Kelas',
            'Siswa',
        ];

        return view('admin.pengguna.edit', compact('pengguna', 'roles'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('pengguna', 'email')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => [
                'required',
                Rule::in([
                    'Admin',
                    'Guru Mata Pelajaran',
                    'Kurikulum',
                    'Kepala Sekolah',
                    'Wali Kelas',
                    'Siswa',
                ]),
            ],
            'nis' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('pengguna', 'nis')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('pengguna', 'nip')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status_pengguna' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'nis' => $request->nis,
            'nip' => $request->nip,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_pengguna' => $request->status_pengguna,
            'status_akademik' => $request->role === 'Siswa'
                ? ($pengguna->role === 'Siswa'
                    ? ($pengguna->status_akademik ?: 'Aktif')
                    : 'Aktif')
                : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
            $data['wajib_ganti_password'] = true;
        }

        $pengguna->update($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        if (auth()->id() === $pengguna->id_pengguna) {
            return redirect()
                ->route('admin.pengguna.index')
                ->with('error', 'Akun yang sedang digunakan tidak boleh dihapus.');
        }

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}