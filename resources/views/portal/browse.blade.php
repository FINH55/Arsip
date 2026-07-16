@extends('layouts.portal')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Jelajahi Arsip</h1>
        <p class="text-gray-500 mt-2">Telusuri dokumen berdasarkan kategori folder.</p>
    </div>

    @if($categories->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($categories as $category)
                <a href="{{ route('home', ['category_id' => $category->id]) }}" class="group bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-nu-green/30 transition-all flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-yellow-50 text-yellow-500 rounded-full flex items-center justify-center mb-4 group-hover:bg-yellow-100 transition-colors">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-8l-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H4V8h16v10z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 group-hover:text-nu-green transition-colors">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $category->archives_count }} Dokumen</p>
                </a>
            @endforeach
        </div>
    @else
        <div class="bg-white p-12 rounded-xl text-center shadow-sm border border-gray-100">
            <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Belum ada kategori</h3>
            <p class="text-gray-500 mt-1">Belum ada arsip publik yang dikategorikan.</p>
        </div>
    @endif
@endsection
