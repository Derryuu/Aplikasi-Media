<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Media;

class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $media = Media::get();
        return response()->json($media);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('prodi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mahasiswa_id' => 'required',
            'kategori_id' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'judul_penelitian' => 'required',
            'tahun_terbit' => 'required',
            'link_media' => 'required',
            'gambar_cover' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $media = new Media();
        $media->fill($request->all());

        $simpan = $media->save();

        if ($simpan) {
            return response()->json([
                'status' => 'success',
            ], 201);
        } else {
            return response()->json([
                'status' => 'error',
                'error' => 'Gagal menyimpan data'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $Media = Media::find($id);

        if (!$Media) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json($Media);
    }

    // EDIT: form edit (kalau pakai view)
    public function edit($id)
    {
        $Media = Media::findOrFail($id);
        return view('media.edit', compact('Media'));
    }

    // UPDATE: update data (PUT/PATCH)
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'mahasiswa_id' => 'required',
            'kategori_id' => 'required',
            'judul' => 'required',
            'deskripsi' => 'required',
            'judul_penelitian' => 'required',
            'tahun_terbit' => 'required',
            'link_media' => 'required',
            'gambar_cover' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $Media = Media::find($id);

        if (!$Media) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $Media->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $Media
        ]);
    }

    // DESTROY: hapus data
    public function destroy($id)
    {
        $Media = Media::find($id);

        if (!$Media) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $Media->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
