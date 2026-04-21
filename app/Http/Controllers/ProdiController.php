<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{
    // INDEX: tampilkan semua data
    public function index()
    {
        $prodi = Prodi::all();
        return response()->json($prodi);
    }

    // CREATE: form tambah (kalau pakai view, jarang dipakai di API)
    public function create()
    {
        return view('prodi.create');
    }

    // STORE: simpan data baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi = Prodi::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ], 201);
    }

    // SHOW: tampilkan detail data
    public function show($id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($prodi);
    }

    // EDIT: form edit (kalau pakai view)
    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('prodi.edit', compact('prodi'));
    }

    // UPDATE: update data (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'sometimes|required',
            'singkatan' => 'sometimes|required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $prodi->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ]);
    }

    // DESTROY: hapus data
    public function destroy($id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
