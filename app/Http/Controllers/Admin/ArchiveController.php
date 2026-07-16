<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\Logger; // Import Logger

class ArchiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Archive::with(['category', 'user'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('archive_code', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $archives = $query->paginate(10);

        return view('admin.archives.index', compact('archives'));
    }

    public function export(Request $request)
    {
        $query = Archive::with(['category', 'user'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('archive_code', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $archives = $query->get();
        $filename = "archives-export-" . date('Y-m-d-His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($archives) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Kode Arsip', 'Judul', 'Kategori', 'Pengirim', 'Penerima', 'Tanggal Surat', 'Status', 'Pengupload']);

            foreach ($archives as $index => $row) {
                fputcsv($file, [
                    $index + 1,
                    $row->archive_code,
                    $row->title,
                    $row->category->name ?? '-',
                    $row->sender,
                    $row->recipient,
                    $row->date_issued,
                    strtoupper($row->visibility),
                    $row->user->name ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function print(Request $request)
    {
        $query = Archive::with(['category', 'user'])->orderBy('date_issued', 'asc'); // Report usually sorted by date

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('archive_code', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $archives = $query->get();

        return view('admin.archives.print', compact('archives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->isPimpinan()) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuat arsip baru.');
        }

        $categories = Category::all();

        return view('admin.archives.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->isPimpinan()) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuat arsip baru.');
        }

        $validated = $request->validate([
            'archive_code' => 'required|string|unique:archives,archive_code',
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sender' => 'nullable|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_issued' => 'required|date',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240', // Max 10MB
            'visibility' => 'required|in:public,private',
        ], [
            'archive_code.required' => 'Kode arsip wajib diisi.',
            'archive_code.unique' => 'Kode arsip sudah digunakan. Silakan cek data arsip lama atau gunakan kode lain.',
            'title.required' => 'Judul dokumen wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori arsip.',
            'date_issued.required' => 'Tanggal dokumen wajib diisi.',
            'file.required' => 'Anda belum mengupload file dokumen.',
            'file.mimes' => 'Format file harus PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file terlalu besar (Maksimal 10MB).',
            'visibility.required' => 'Status visibilitas harus dipilih.',
        ]);

        // Handle File Upload
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('archives', 'public');
            $validated['file_path'] = $path;
        }

        $validated['user_id'] = auth()->id() ?? 1; // Fallback to ID 1 if auth not ready

        Archive::create($validated);

        Logger::log('CREATE', 'Arsip: ' . $validated['archive_code'], 'Judul: ' . $validated['title']);

        return redirect()->route('admin.archives.index')
            ->with('success', 'Arsip berhasil diunggah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Archive $archive)
    {
        return view('admin.archives.show', compact('archive'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Archive $archive)
    {
        if (auth()->user()->isPimpinan()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit arsip.');
        }

        $categories = Category::all();

        return view('admin.archives.edit', compact('archive', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Archive $archive)
    {
        if (auth()->user()->isPimpinan()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengupdate arsip.');
        }

        $validated = $request->validate([
            'archive_code' => 'required|string|unique:archives,archive_code,' . $archive->id,
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sender' => 'nullable|string|max:255',
            'recipient' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'date_issued' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'visibility' => 'required|in:public,private',
        ], [
            'archive_code.required' => 'Kode arsip wajib diisi.',
            'archive_code.unique' => 'Kode arsip sudah digunakan oleh dokumen lain. Gunakan kode unik.',
            'title.required' => 'Judul dokumen wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori arsip.',
            'date_issued.required' => 'Tanggal dokumen wajib diisi.',
            'file.mimes' => 'Format file harus PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file terlalu besar (Maksimal 10MB).',
            'visibility.required' => 'Status visibilitas harus dipilih.',
        ]);


        if ($request->hasFile('file')) {
            // Delete old file
            if ($archive->file_path && Storage::disk('public')->exists($archive->file_path)) {
                Storage::disk('public')->delete($archive->file_path);
            }
            
            $path = $request->file('file')->store('archives', 'public');
            $validated['file_path'] = $path;
        }

        $archive->update($validated);

        Logger::log('UPDATE', 'Arsip: ' . $archive->archive_code, 'Perubahan data arsip.');

        return redirect()->route('admin.archives.index')
            ->with('success', 'Arsip berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Archive $archive)
    {
        if (auth()->user()->isPimpinan()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus arsip.');
        }

        // Soft delete handles the record, file remains for now (or force delete to remove file)
        $archive->delete();

        Logger::log('DELETE', 'Arsip: ' . $archive->archive_code, 'Arsip dihapus (Soft Delete).');

        return redirect()->route('admin.archives.index')
            ->with('success', 'Arsip berhasil dihapus (Soft Delete).');
    }
}
