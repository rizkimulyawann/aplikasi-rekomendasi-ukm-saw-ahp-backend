<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SubKriteria;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class SubKriteriaController extends Controller
{
    public function index()
    {
        $subKriterias = SubKriteria::with('kriteria')->get();
        return view('sub-kriteria.index', compact('subKriterias'));
    }

    public function create()
    {
        $kriterias = Kriteria::all();
        return view('sub-kriteria.create', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|numeric|min:0',
        ]);

        SubKriteria::create($request->all());

        return redirect()->route('sub-kriteria.index')->with('success', 'Sub kriteria berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);
        $kriterias = Kriteria::all();
        return view('sub-kriteria.edit', compact('subKriteria', 'kriterias'));
    }

    public function update(Request $request, string $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);

        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|numeric|min:0',
        ]);

        $subKriteria->update($request->all());

        return redirect()->route('sub-kriteria.index')->with('success', 'Sub kriteria berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $subKriteria = SubKriteria::findOrFail($id);
        $subKriteria->delete();

        return redirect()->route('sub-kriteria.index')->with('success', 'Sub kriteria berhasil dihapus');
    }
}
