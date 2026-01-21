<?php

namespace App\Http\Controllers;

use App\Models\Sepeda;
use App\Models\JenisSepeda;
use Illuminate\Http\Request;

class SepedaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sepedas = Sepeda::with('jenisSepeda')->paginate(10);
        return view('sepeda.index', compact('sepedas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisSepedas = JenisSepeda::all();
        return view('sepeda.create', compact('jenisSepedas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_seri' => 'required|string|unique:sepedas|max:255',
            'jenis_sepeda_id' => 'required|exists:jenis_sepedas,id',
            'status' => 'required|in:tersedia,disewa',
        ]);

        Sepeda::create($validated);

        return redirect()->route('sepeda.index')
                        ->with('success', 'Sepeda berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sepeda $sepeda)
    {
        $sepeda->load('jenisSepeda', 'penyewaans');
        return view('sepeda.show', compact('sepeda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sepeda $sepeda)
    {
        $jenisSepedas = JenisSepeda::all();
        return view('sepeda.edit', compact('sepeda', 'jenisSepedas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sepeda $sepeda)
    {
        $validated = $request->validate([
            'nomor_seri' => 'required|string|unique:sepedas,nomor_seri,' . $sepeda->id . '|max:255',
            'jenis_sepeda_id' => 'required|exists:jenis_sepedas,id',
            'status' => 'required|in:tersedia,disewa',
        ]);

        $sepeda->update($validated);

        return redirect()->route('sepeda.index')
                        ->with('success', 'Sepeda berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sepeda $sepeda)
    {
        // Cek apakah ada penyewaan yang aktif
        if ($sepeda->penyewaans()->where('status', 'sedang_disewa')->count() > 0) {
            return redirect()->route('sepeda.index')
                            ->with('error', 'Tidak bisa menghapus sepeda yang sedang disewa');
        }

        $sepeda->delete();

        return redirect()->route('sepeda.index')
                        ->with('success', 'Sepeda berhasil dihapus');
    }
}
