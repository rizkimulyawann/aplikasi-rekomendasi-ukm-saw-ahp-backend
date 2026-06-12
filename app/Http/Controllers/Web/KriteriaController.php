<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::with('subKriteria')->get();
        return view('kriteria.index', compact('kriterias'));
    }

    public function create()
    {
        Log::info('Kriteria Create', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
        ]);
        
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu.']);
        }
        
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        Log::info('Kriteria Store - Start', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
            'session_id' => $request->session()->getId(),
            'input' => $request->all(),
        ]);

        if (!Auth::check()) {
            Log::warning('Kriteria Store - User not authenticated, redirecting to login');
            return redirect()->route('login')->withErrors(['error' => 'Session expired. Silakan login kembali.']);
        }

        $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode',
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'nullable|numeric|min:0|max:1',
        ]);

        try {
            $kriteria = Kriteria::create([
                'kode' => $request->kode,
                'nama' => $request->nama,
                'tipe' => $request->tipe,
                'bobot' => $request->bobot ?? 0,
            ]);

            Log::info('Kriteria Store - Success', [
                'kriteria_id' => $kriteria->id,
                'kode' => $kriteria->kode,
            ]);

            return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Kriteria Store - Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withErrors(['error' => 'Gagal menambahkan Kriteria: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, string $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode,' . $id,
            'nama' => 'required|string|max:255',
            'tipe' => 'required|in:benefit,cost',
            'bobot' => 'nullable|numeric|min:0|max:1',
        ]);

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus');
    }
}
