<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UkmController extends Controller
{
    public function index()
    {
        Log::info('UKM Index', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
        ]);
        $ukms = Ukm::all();
        return view('ukm.index', compact('ukms'));
    }

    public function create()
    {
        Log::info('UKM Create', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
            'session_id' => request()->session()->getId(),
        ]);
        
        if (!Auth::check()) {
            Log::warning('UKM Create - User not authenticated, redirecting to login');
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu.']);
        }
        
        return view('ukm.create');
    }

    public function store(Request $request)
    {
        // Log pertama kali method dipanggil
        Log::info('UKM Store - METHOD CALLED', [
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'user_email' => Auth::user() ? Auth::user()->email : null,
            'session_id' => $request->session()->getId(),
            'input' => $request->all(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
        ]);

        if (!Auth::check()) {
            Log::warning('UKM Store - User not authenticated, redirecting to login');
            return redirect()->route('login')->withErrors(['error' => 'Session expired. Silakan login kembali.']);
        }

        // Validasi dengan logging
        Log::info('UKM Store - Before Validation', [
            'kode' => $request->kode,
            'nama' => $request->nama,
        ]);

        try {
            $validated = $request->validate([
                'kode' => 'required|string|max:10|unique:ukm,kode',
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
            ]);

            Log::info('UKM Store - Validation Passed', [
                'validated' => $validated,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('UKM Store - Validation Failed', [
                'errors' => $e->errors(),
                'input' => $request->all(),
            ]);
            return back()->withErrors($e->errors())->withInput();
        }

        try {
            Log::info('UKM Store - Before Create', [
                'data' => [
                    'kode' => $request->kode,
                    'nama' => $request->nama,
                    'deskripsi' => $request->deskripsi,
                ],
            ]);

            $ukm = Ukm::create([
                'kode' => $request->kode,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
            ]);

            Log::info('UKM Store - Success', [
                'ukm_id' => $ukm->id,
                'kode' => $ukm->kode,
                'nama' => $ukm->nama,
            ]);

            return redirect()->route('ukm.index')->with('success', 'UKM berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('UKM Store - Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withErrors(['error' => 'Gagal menambahkan UKM: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(string $id)
    {
        $ukm = Ukm::findOrFail($id);
        return view('ukm.show', compact('ukm'));
    }

    public function edit(string $id)
    {
        Log::info('UKM Edit', [
            'ukm_id' => $id,
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
        ]);
        
        $ukm = Ukm::findOrFail($id);
        return view('ukm.edit', compact('ukm'));
    }

    public function update(Request $request, string $id)
    {
        Log::info('UKM Update - Start', [
            'ukm_id' => $id,
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
            'input' => $request->all(),
        ]);

        $ukm = Ukm::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:10|unique:ukm,kode,' . $id,
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        try {
            $ukm->update([
                'kode' => $request->kode,
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
            ]);

            Log::info('UKM Update - Success', [
                'ukm_id' => $ukm->id,
            ]);

            return redirect()->route('ukm.index')->with('success', 'UKM berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('UKM Update - Error', [
                'message' => $e->getMessage(),
            ]);
            return back()->withErrors(['error' => 'Gagal mengupdate UKM: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(string $id)
    {
        Log::info('UKM Destroy', [
            'ukm_id' => $id,
            'user_authenticated' => Auth::check(),
            'user_id' => Auth::id(),
        ]);
        
        $ukm = Ukm::findOrFail($id);
        $ukm->delete();

        Log::info('UKM Destroy - Success', [
            'ukm_id' => $id,
        ]);

        return redirect()->route('ukm.index')->with('success', 'UKM berhasil dihapus');
    }
}
