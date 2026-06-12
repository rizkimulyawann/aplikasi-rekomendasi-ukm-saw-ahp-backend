<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class UserSubKriteriaController extends Controller
{
    public function index(Request $request)
    {
        $query = SubKriteria::with('kriteria');

        if ($request->has('kriteria_id')) {
            $query->where('kriteria_id', $request->kriteria_id);
        }

        $subKriterias = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Data sub kriteria berhasil diambil',
            'data' => $subKriterias,
        ]);
    }

    public function show(string $id)
    {
        $subKriteria = SubKriteria::with('kriteria')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data sub kriteria berhasil diambil',
            'data' => $subKriteria,
        ]);
    }
}
