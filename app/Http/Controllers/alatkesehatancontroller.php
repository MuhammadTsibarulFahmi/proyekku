<?php

namespace App\Http\Controllers;

use App\Models\AlatKesehatan;
use Illuminate\Http\Request;

class AlatKesehatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alatkesehatans = AlatKesehatan::orderBy('id', 'desc')->paginate(10);
        return view('alatkesehatan.index', compact('alatkesehatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('alatkesehatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat'       => 'required|string|max:255',
            'kategori'        => 'required|string|max:255',
            'jumlah'          => 'required|integer|min:1',
            'kondisi'         => 'required|string|max:255',
            'serial_number'   => 'required|string|max:255|unique:alatkesehatans,serial_number',
            'tahun_produksi'  => 'required|integer|min:1900|max:' . date('Y'),
            'merek'           => 'required|string|max:255',
        ]);

        AlatKesehatan::create($data);

        return redirect()->route('alatkesehatan.index')
            ->with('success', 'Data alat kesehatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AlatKesehatan $alatkesehatan)
    {
        return view('alatkesehatan.show', compact('alatkesehatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AlatKesehatan $alatkesehatan)
    {
        return view('alatkesehatan.edit', compact('alatkesehatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AlatKesehatan $alatkesehatan)
    {
        $data = $request->validate([
            'nama_alat'       => 'required|string|max:255',
            'kategori'        => 'required|string|max:255',
            'jumlah'          => 'required|integer|min:1',
            'kondisi'         => 'required|string|max:255',
            'serial_number'   => 'required|string|max:255|unique:alatkesehatans,serial_number,' . $alatkesehatan->id,
            'tahun_produksi'  => 'required|integer|min:1900|max:' . date('Y'),
            'merek'           => 'required|string|max:255',
        ]);

        $alatkesehatan->update($data);

        return redirect()->route('alatkesehatan.index')
            ->with('success', 'Data alat kesehatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AlatKesehatan $alatkesehatan)
    {
        $alatkesehatan->delete();

        return redirect()->route('alatkesehatan.index')
            ->with('success', 'Data alat kesehatan berhasil dihapus.');
    }
}
