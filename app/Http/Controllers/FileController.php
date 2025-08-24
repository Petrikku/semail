<?php

namespace App\Http\Controllers;

use App\Models\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $files = UploadedFile::when($search, function ($query, $search) {
                $query->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('nama_asli', 'like', '%' . $search . '%')
                      ->orWhere('tipe_file', 'like', '%' . $search . '%')
                      ->orWhere('uploaded_by', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('files.index', compact('files', 'search'));
    }

    public function create()
    {
        return view('files.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tipe_file' => 'required|in:checksheet,master_schedule',
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        
        // Simpan file ke storage
        $path = $file->storeAs('uploads', $fileName, 'public');

        // Simpan data ke database
        UploadedFile::create([
            'nama' => $request->nama,
            'nama_file' => $fileName,
            'nama_asli' => $file->getClientOriginalName(),
            'path' => $path,
            'tipe_file' => $request->tipe_file,
            'mime_type' => $file->getClientMimeType(),
            'ukuran_file' => $file->getSize(),
            'uploaded_by' => auth()->check() ? auth()->user()->name : 'Guest',
        ]);

        return redirect()->route('files.index')->with('success', 'File berhasil diupload!');
    }

    public function destroy($id)
    {
        $file = UploadedFile::findOrFail($id);
        
        // Hapus file dari storage
        Storage::disk('public')->delete($file->path);
        
        // Hapus data dari database
        $file->delete();

        return redirect()->route('files.index')->with('success', 'File berhasil dihapus!');
    }

    public function download($id)
    {
        $file = UploadedFile::findOrFail($id);
        return Storage::disk('public')->download($file->path, $file->nama_asli);
    }
}