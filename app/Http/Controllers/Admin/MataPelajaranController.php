<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mataPelajaran = MataPelajaran::orderBy('nama_mata_pelajaran')->get();

        return view('admin.mata-pelajaran.index', compact('mataPelajaran'));
    }

    public function create()
    {
        return view('admin.mata-pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                'unique:mata_pelajaran,kode_mapel',
            ],
            'nama_mata_pelajaran' => [
                'required',
                'string',
                'max:100',
            ],
            'kelompok_mapel' => [
                'nullable',
                'string',
                'max:50',
            ],
            'kkm' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mata_pelajaran.required' => 'Nama mata pelajaran wajib diisi.',
            'kkm.required' => 'KKM wajib diisi.',
            'kkm.numeric' => 'KKM harus berupa angka.',
        ]);

        MataPelajaran::create([
            'kode_mapel' => strtoupper($request->kode_mapel),
            'nama_mata_pelajaran' => $request->nama_mata_pelajaran,
            'kelompok_mapel' => $request->kelompok_mapel,
            'kkm' => $request->kkm,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        return view('admin.mata-pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $request->validate([
            'kode_mapel' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mata_pelajaran', 'kode_mapel')
                    ->ignore($mataPelajaran->id_mata_pelajaran, 'id_mata_pelajaran'),
            ],
            'nama_mata_pelajaran' => [
                'required',
                'string',
                'max:100',
            ],
            'kelompok_mapel' => [
                'nullable',
                'string',
                'max:50',
            ],
            'kkm' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah digunakan.',
            'nama_mata_pelajaran.required' => 'Nama mata pelajaran wajib diisi.',
            'kkm.required' => 'KKM wajib diisi.',
            'kkm.numeric' => 'KKM harus berupa angka.',
        ]);

        $mataPelajaran->update([
            'kode_mapel' => strtoupper($request->kode_mapel),
            'nama_mata_pelajaran' => $request->nama_mata_pelajaran,
            'kelompok_mapel' => $request->kelompok_mapel,
            'kkm' => $request->kkm,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()
            ->route('admin.mata-pelajaran.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}