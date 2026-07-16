@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <div class="bg-white border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-4 pt-16 pb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Cari Dokumen & Arsip Digital</h1>
            <p class="text-lg text-gray-500 mb-8">Pusat Pencarian Data dan Kearsipan Pemerintah Desa Wanayasa</p>
            
            <form action="{{ route('home') }}" method="GET" class="relative max-w-2xl mx-auto">
                <div class="flex shadow-sm rounded-lg overflow-hidden border border-gray-200 focus-within:ring-2 focus-within:ring-nu-blue focus-within:border-nu-blue transition-all">
                    <div class="flex-shrink-0 bg-gray-50 border-r border-gray-200">
                        <select name="category_id" class="h-full py-3 px-4 bg-transparent border-none text-gray-600 text-sm focus:ring-0 cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full py-3 px-4 text-gray-700 bg-white border-none focus:ring-0" placeholder="Ketik judul, nomor surat, atau kata kunci...">
                    <button type="submit" class="bg-nu-green hover:bg-[#0096cc] text-white px-6 font-medium transition-colors flex items-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">
                @if(request('search') || request('category_id'))
                    Hasil Pencarian
                @else
                    Arsip Terbaru
                @endif
            </h2>
            <span class="text-sm text-gray-500">Menampilkan {{ $archives->count() }} dari {{ $archives->total() }} dokumen</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($archives as $archive)
                <a href="{{ route('public.archives.show', $archive) }}" class="group bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all p-5 flex flex-col h-full">
                    <div class="flex items-start justify-between mb-3">
                        <span class="inline-block px-2.5 py-1 rounded-md text-xs font-medium bg-green-50 text-nu-green border border-green-100">
                            {{ $archive->category->name }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $archive->created_at->diffForHumans() }}</span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-nu-green transition-colors line-clamp-2">{{ $archive->title }}</h3>
                    <p class="text-sm text-gray-500 mb-4 flex-grow line-clamp-3">{{ $archive->description ?? 'Tidak ada deskripsi.' }}</p>
                    
                    <div class="pt-4 border-t border-gray-50 flex items-center justify-between text-sm">
                        <span class="font-mono text-gray-400 bg-gray-50 px-2 py-1 rounded">{{ $archive->archive_code }}</span>
                        <span class="text-nu-green font-medium flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            Lihat Detail
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Tidak ada arsip ditemukan</h3>
                    <p class="text-gray-500">Coba ubah kata kunci pencarian atau kategori Anda.</p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 text-nu-green font-medium hover:underline">Reset Filter</a>
                </div>
            @endforelse
        </div>

        @if($archives->hasPages())
            <div class="mt-8">
                {{ $archives->links() }}
            </div>
        @endif
    </div>
@endsection
