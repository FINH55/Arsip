<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Category;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
    /**
     * Display a listing of public archives.
     */
    public function index(Request $request)
    {
        $query = Archive::publicOnly()->with('category')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('archive_code', 'like', "%{$search}%");
            });
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $archives = $query->paginate(12);
        $categories = Category::has('archives')->get();

        return view('public.home', compact('archives', 'categories'));
    }

    /**
     * Display the specified public archive.
     */
    public function show(Archive $archive)
    {
        // Enforce visibility check
        if ($archive->visibility !== 'public') {
            abort(404); // Pretend it doesn't exist
        }

        return view('public.show', compact('archive'));
    }
}
