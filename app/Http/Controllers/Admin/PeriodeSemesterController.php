<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeSemester;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodeSemesterController extends Controller
{
    public function index()
    {
        $periodeSemester = PeriodeSemester::orderByDesc('tahun_ajaran')
            ->orderBy('semester')
            ->get();

        return view('admin.periode-semester.index', compact('periodeSemester'));
    }

    public function create()
    {
        return view('admin.periode-semester.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'max:20',
            ],
            'semester' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
                Rule::unique('periode_semester', 'semester')
                    ->where('tahun_ajaran', $request->tahun_ajaran),
            ],
            'tanggal_mulai' => [
                'nullable',
                'date',
            ],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.unique' => 'Periode semester tersebut sudah ada.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        if ($request->status_aktif == '1') {
            PeriodeSemester::where('status_aktif', true)->update([
                'status_aktif' => false,
            ]);
        }

        PeriodeSemester::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.periode-semester.index')
            ->with('success', 'Data periode semester berhasil ditambahkan.');
    }

    public function edit(PeriodeSemester $periodeSemester)
    {
        return view('admin.periode-semester.edit', compact('periodeSemester'));
    }

    public function update(Request $request, PeriodeSemester $periodeSemester)
    {
        $request->validate([
            'tahun_ajaran' => [
                'required',
                'string',
                'max:20',
            ],
            'semester' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
                Rule::unique('periode_semester', 'semester')
                    ->where('tahun_ajaran', $request->tahun_ajaran)
                    ->ignore($periodeSemester->id_periode_semester, 'id_periode_semester'),
            ],
            'tanggal_mulai' => [
                'nullable',
                'date',
            ],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status_aktif' => [
                'required',
                Rule::in(['1', '0']),
            ],
        ], [
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'semester.required' => 'Semester wajib dipilih.',
            'semester.unique' => 'Periode semester tersebut sudah ada.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        if ($request->status_aktif == '1') {
            PeriodeSemester::where('id_periode_semester', '!=', $periodeSemester->id_periode_semester)
                ->update([
                    'status_aktif' => false,
                ]);
        }

        $periodeSemester->update([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester' => $request->semester,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()
            ->route('admin.periode-semester.index')
            ->with('success', 'Data periode semester berhasil diperbarui.');
    }

    public function destroy(PeriodeSemester $periodeSemester)
    {
        $periodeSemester->delete();

        return redirect()
            ->route('admin.periode-semester.index')
            ->with('success', 'Data periode semester berhasil dihapus.');
    }
}