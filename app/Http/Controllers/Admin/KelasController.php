<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:20',
                'unique:kelas,nama_kelas',
            ],
            'tingkat' => [
                'required',
                Rule::in(['7', '8', '9']),
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'keterangan' => $request->keterangan,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {
        return view('admin.kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id_kelas, 'id_kelas'),
            ],
            'tingkat' => [
                'required',
                Rule::in(['7', '8', '9']),
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah digunakan.',
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'keterangan' => $request->keterangan,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}