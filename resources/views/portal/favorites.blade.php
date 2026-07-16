@extends('layouts.portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Arsip Favorit</h1>
    <p class="text-gray-500">Daftar arsip yang Anda simpan untuk akses cepat.</p>
</div>

@if($favorites->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($favorites as $fav)
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-all p-5 flex flex-col h-full relative group">
                <!-- Delete Button -->
                <form action="{{ route('portal.favorites.toggle', $fav->archive) }}" method="POST" class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                    @csrf
                    <button type="submit" class="bg-white rounded-full p-2 text-red-400 hover:text-red-600 shadow-sm border border-gray-100" title="Hapus dari Favorit">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </form>

                <div class="mb-3">
                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold bg-green-50 text-nu-green">
                        {{ $fav->archive->category->name }}
                    </span>
                </div>
                
                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">
                    <a href="{{ route('public.archives.show', $fav->archive) }}" class="hover:text-nu-green transition-colors">
                        {{ $fav->archive->title }}
                    </a>
                </h3>
                
                <p class="text-sm text-gray-500 mb-4 line-clamp-3 flex-1">
                    {{ $fav->archive->description }}
                </p>

                <div class="pt-4 border-t border-gray-50 flex justify-between items-center">
                    <span class="text-xs text-gray-400">Disimpan {{ $fav->created_at->diffForHumans() }}</span>
                    <a href="{{ route('portal.download', $fav->archive) }}" class="text-sm font-medium text-nu-green hover:underline flex items-center gap-1">
                        Download
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $favorites->links() }}
    </div>
@else
    <div class="bg-white rounded-xl p-12 text-center border dashed border-2 border-gray-200">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 text-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </div>
        <h3 class="text-lg font-medium text-gray-500">Belum ada arsip favorit.</h3>
        <p class="text-gray-400 mt-1">Tandai arsip dengan ikon hati untuk menyimpannya di sini.</p>
        <a href="{{ route('home') }}" class="inline-block mt-4 text-nu-green font-bold hover:underline">Cari Arsip</a>
    </div>
@endif
@endsection
