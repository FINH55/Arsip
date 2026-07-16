@extends('layouts.public')

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600">Home</a></li>
                    <li><span class="text-gray-300">/</span></li>
                    <li><a href="{{ route('home', ['category_id' => $archive->category_id]) }}" class="text-gray-400 hover:text-gray-600">{{ $archive->category->name }}</a></li>
                    <li><span class="text-gray-300">/</span></li>
                    <li class="text-gray-800 font-medium truncate max-w-xs" aria-current="page">{{ $archive->title }}</li>
                </ol>
            </nav>

            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-6">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-nu-green mb-3 border border-green-100">
                                {{ $archive->category->name }}
                            </span>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2 leading-tight">{{ $archive->title }}</h1>
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ \Carbon\Carbon::parse($archive->date_issued)->isoFormat('D MMMM Y') }}
                                </span>
                                <span class="font-mono bg-gray-100 px-2 py-0.5 rounded">{{ $archive->archive_code }}</span>
                                @if($archive->sender)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        Dari: {{ $archive->sender }}
                                    </span>
                                @endif
                                @if($archive->recipient)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                        Untuk: {{ $archive->recipient }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex-shrink-0 flex flex-col gap-3">
                             <a href="{{ route('portal.download', $archive) }}" class="w-full md:w-auto bg-nu-green hover:shadow-blue-900/10 text-white font-medium py-3 px-6 rounded-lg shadow-md transition-all flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download Dokumen
                            </a>

                            @auth
                                <form action="{{ route('portal.favorites.toggle', $archive) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full md:w-auto bg-white hover:bg-red-50 text-red-500 border border-red-200 font-medium py-3 px-6 rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                        @if(auth()->user()->favorites()->where('archive_id', $archive->id)->exists())
                                            Hapus Favorit
                                        @else
                                            Simpan Favorit
                                        @endif
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="p-8 bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Dokumen</h3>
                    <div class="prose max-w-none text-gray-600 leading-relaxed">
                        <p>{{ $archive->description ?? 'Tidak ada ringkasan tersedia untuk dokumen ini.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
