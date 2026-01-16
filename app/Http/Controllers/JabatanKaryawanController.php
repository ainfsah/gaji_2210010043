<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JabatanKaryawan;
use App\Models\Jabatan;
use App\Models\Karyawan;
use DataTables;
use Session;
use Alert;

class JabatanKaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('masterdata.jabatan_karyawan.index');
    }

    public function getJabatanKaryawan(Request $request)
    {
        if ($request->ajax()) {
            $jabatanKaryawan = JabatanKaryawan::with(['jabatan', 'karyawan'])->get();
            return DataTables::of($jabatanKaryawan)
                ->editColumn('aksi', function ($jabatanKaryawan) {
                    return view('partials._action', [
                        'model' => $jabatanKaryawan,
                        'form_url' => route('jabatan-karyawan.destroy', $jabatanKaryawan->id),
                        'edit_url' => route('jabatan-karyawan.edit', $jabatanKaryawan->id),
                    ]);
                })
                ->editColumn('jabatan.nama_jabatan', function ($jabatanKaryawan) {
                    return $jabatanKaryawan->jabatan->nama_jabatan ?? '-';
                })
                ->editColumn('karyawan.nama_lengkap', function ($jabatanKaryawan) {
                    return $jabatanKaryawan->karyawan->nama_lengkap ?? '-';
                })
                ->addIndexColumn()
                ->rawColumns(['aksi'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatans = Jabatan::all();
        $karyawans = Karyawan::all();
        return view('masterdata.jabatan_karyawan.tambah', compact('jabatans', 'karyawans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'jabatan_id' => 'required|exists:jabatan,id',
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        JabatanKaryawan::create($request->all());

        Alert::success('Sukses', 'Berhasil Menambahkan Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JabatanKaryawan $jabatanKaryawan)
    {
        $jabatans = Jabatan::all();
        $karyawans = Karyawan::all();
        return view('masterdata.jabatan_karyawan.edit', compact('jabatanKaryawan', 'jabatans', 'karyawans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JabatanKaryawan $jabatanKaryawan)
    {
        $this->validate($request, [
            'jabatan_id' => 'required|exists:jabatan,id',
            'karyawan_id' => 'required|exists:karyawan,id',
            'tanggal_mulai' => 'required|date',
        ]);

        $jabatanKaryawan->update($request->all());

        Alert::success('Sukses', 'Berhasil Mengupdate Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JabatanKaryawan $jabatanKaryawan)
    {
        $jabatanKaryawan->delete();
        Alert::success('Sukses', 'Berhasil Menghapus Jabatan Karyawan');
        return redirect()->route('jabatan-karyawan.index');
    }
}
