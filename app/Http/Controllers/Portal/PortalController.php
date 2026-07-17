<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\DownloadHistory;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $favoritesCount = $user->favorites()->count();
        $downloadsCount = $user->downloadHistories()->count();
        $recentDownloads = $user->downloadHistories()->with('archive')->latest('downloaded_at')->take(5)->get();

        // Fetch 5 latest PUBLIC archives for "Arsip Terbaru" section
        $latestArchives = Archive::where('visibility', 'public')->with('category')->latest()->take(5)->get();

        return view('portal.dashboard', compact('favoritesCount', 'downloadsCount', 'recentDownloads', 'latestArchives'));
    }

    public function browse()
    {
        $categories = \App\Models\Category::whereHas('archives', function($q){
            $q->where('visibility', 'public');
        })->withCount(['archives' => function($q){
            $q->where('visibility', 'public');
        }])->get();

        return view('portal.browse', compact('categories'));
    }

    public function favorites()
    {
        $favorites = auth()->user()->favorites()->with('archive.category')->latest()->paginate(12);
        return view('portal.favorites', compact('favorites'));
    }

    public function toggleFavorite(Request $request, Archive $archive)
    {
        $user = auth()->user();
        
        $favorite = Favorite::where('user_id', $user->id)
                            ->where('archive_id', $archive->id)
                            ->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Dihapus dari favorit.');
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'archive_id' => $archive->id
            ]);
            return back()->with('success', 'Ditambahkan ke favorit.');
        }
    }

    public function history()
    {
        $histories = auth()->user()->downloadHistories()->with('archive.category')->latest('downloaded_at')->paginate(20);
        return view('portal.history', compact('histories'));
    }

    public function download(Archive $archive)
    {
        // Check visibility
        if ($archive->visibility !== 'public' && !auth()->user()->isAdmin() && !auth()->user()->isPimpinan()) {
             abort(403);
        }

        // Record History
        DownloadHistory::create([
            'user_id' => auth()->id(),
            'archive_id' => $archive->id,
            'downloaded_at' => now(),
        ]);

        // --- BAGIAN YANG DIUBAH MULAI DARI SINI ---
        
        // 1. Tentukan path file langsung ke folder public/storage
        $filePath = public_path('storage/' . $archive->file_path);

        // 2. Cek apakah file fisiknya ada di server sebelum di-download
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File tidak ditemukan di server.');
        }

        // 3. Return response download (tetap mengembalikan data download)
        return response()->download(
            $filePath, 
            $archive->archive_code . ' - ' . $archive->title . '.' . pathinfo($archive->file_path, PATHINFO_EXTENSION)
        );
        
        // --- BAGIAN YANG DIUBAH SELESAI ---
    }
}