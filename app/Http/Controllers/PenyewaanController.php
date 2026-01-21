<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Sepeda;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PenyewaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penyewaans = Penyewaan::with('user', 'sepeda.jenisSepeda')->paginate(10);
        return view('penyewaan.index', compact('penyewaans'));
    }
    public function history()
    {
        $penyewaans = Penyewaan::with('user', 'sepeda.jenisSepeda')->paginate(10);
        return view('penyewaan.history', compact('penyewaans'));
    }

    /**
     * Show the form for creating a new resource (Penyewaan).
     */
    public function create()
    {
        $sepedas = Sepeda::where('status', 'tersedia')->with('jenisSepeda')->get();
        return view('penyewaan.create', compact('sepedas'));
    }

    /**
     * Store a newly created Penyewaan in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sepeda_id' => 'required|exists:sepedas,id',
            'tanggal_penyewaan' => 'required|date|after_or_equal:today',
        ]);

        $sepeda = Sepeda::findOrFail($validated['sepeda_id']);

        // Cek status sepeda
        if ($sepeda->status !== 'tersedia') {
            return redirect()->back()
                            ->with('error', 'Sepeda ini tidak tersedia untuk disewa');
        }

        // Buat penyewaan baru
        $penyewaan = new Penyewaan();
        $penyewaan->user_id = Auth::id();
        $penyewaan->sepeda_id = $validated['sepeda_id'];
        $penyewaan->tanggal_penyewaan = $validated['tanggal_penyewaan'];
        $penyewaan->harga_per_hari = $sepeda->jenisSepeda->harga_per_hari;
        $penyewaan->status = 'sedang_disewa';
        $penyewaan->save();

        // Update status sepeda menjadi 'disewa'
        $sepeda->update(['status' => 'disewa']);

        return redirect()->route('penyewaan.index')
                        ->with('success', 'Sepeda berhasil disewa');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penyewaan $penyewaan)
    {
        $penyewaan->load('user', 'sepeda.jenisSepeda');
        return view('penyewaan.show', compact('penyewaan'));
    }

    /**
     * Show the form for pengembalian (return) sepeda.
     */
    public function editPengembalian(Penyewaan $penyewaan)
    {
        if ($penyewaan->status !== 'sedang_disewa') {
            return redirect()->route('penyewaan.index')
                            ->with('error', 'Penyewaan ini sudah dikembalikan');
        }

        $penyewaan->load('sepeda.jenisSepeda');
        return view('penyewaan.pengembalian', compact('penyewaan'));
    }

    /**
     * Process pengembalian (return) sepeda.
     */
    public function updatePengembalian(Request $request, Penyewaan $penyewaan)
    {
        $validated = $request->validate([
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_penyewaan',
        ]);

        // Hitung total bayar
        $penyewaan->tanggal_pengembalian = $validated['tanggal_pengembalian'];
        $penyewaan->hitungTotalBayar();
        $penyewaan->status = 'sudah_dikembalikan';
        $penyewaan->save();

        // Update status sepeda kembali menjadi 'tersedia'
        $penyewaan->sepeda->update(['status' => 'tersedia']);

        return redirect()->route('penyewaan.index')
                        ->with('success', 'Sepeda berhasil dikembalikan. Total bayar: Rp ' . number_format($penyewaan->total_bayar, 0, ',', '.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penyewaan $penyewaan)
    {
        if ($penyewaan->status === 'sedang_disewa') {
            return redirect()->route('penyewaan.index')
                            ->with('error', 'Tidak bisa menghapus penyewaan yang masih berlangsung');
        }

        $penyewaan->delete();

        return redirect()->route('penyewaan.index')
                        ->with('success', 'Data penyewaan berhasil dihapus');
    }
}
