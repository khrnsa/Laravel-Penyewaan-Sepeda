<?php

namespace App\Http\Controllers;

use App\Models\JenisSepeda;
use Illuminate\Http\Request;

class JenisSepedaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisSepedas = JenisSepeda::paginate(10);
        return view('jenis-sepeda.index', compact('jenisSepedas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-sepeda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_sepedas',
            'deskripsi' => 'nullable|string',
            'harga_per_hari' => 'required|numeric|min:0',
        ]);

        JenisSepeda::create($validated);

        return redirect()->route('jenis-sepeda.index')
                        ->with('success', 'Jenis sepeda berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisSepeda $jenisSepeda)
    {
        return view('jenis-sepeda.show', compact('jenisSepeda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JenisSepeda $jenisSepeda)
    {
        return view('jenis-sepeda.edit', compact('jenisSepeda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JenisSepeda $jenisSepeda)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_sepedas,nama,' . $jenisSepeda->id,
            'deskripsi' => 'nullable|string',
            'harga_per_hari' => 'required|numeric|min:0',
        ]);

        $jenisSepeda->update($validated);

        return redirect()->route('jenis-sepeda.index')
                        ->with('success', 'Jenis sepeda berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisSepeda $jenisSepeda)
    {
        // Cek apakah ada sepeda yang terkait
        if ($jenisSepeda->sepedas()->count() > 0) {
            return redirect()->route('jenis-sepeda.index')
                            ->with('error', 'Tidak bisa menghapus jenis sepeda yang masih memiliki sepeda');
        }

        $jenisSepeda->delete();

        return redirect()->route('jenis-sepeda.index')
                        ->with('success', 'Jenis sepeda berhasil dihapus');
    }
}
