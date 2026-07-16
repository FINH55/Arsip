@extends('layouts.portal')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-500 mt-2">Ini adalah dashboard personal Anda untuk mengelola arsip dan riwayat.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
        <div class="w-14 h-14 rounded-full bg-red-50 text-red-500 flex items-center justify-center text-2xl">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </div>
        <div class="ml-5">
            <span class="block text-3xl font-bold text-gray-800">{{ $favoritesCount }}</span>
            <span class="text-gray-500 text-sm">Arsip Disimpan (Favorit)</span>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
        <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-2xl">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
        </div>
        <div class="ml-5">
            <span class="block text-3xl font-bold text-gray-800">{{ $downloadsCount }}</span>
            <span class="text-gray-500 text-sm">Total Dokumen Diunduh</span>
        </div>
    </div>
</div>

<!-- Latest Archives -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Arsip Terbaru Dari Fakultas</h3>
        <span class="text-xs text-gray-400">5 Dokumen Terakhir</span>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($latestArchives as $archive)
            <div class="p-6 hover:bg-gray-50 transition-colors flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-green-50 p-2 rounded text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">{{ $archive->title }}</h4>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs font-semibold bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $archive->category->name ?? 'Umum' }}</span>
                            <span class="text-xs text-gray-500">{{ $archive->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('public.archives.show', $archive) }}" class="text-sm font-medium text-nu-green hover:underline">
                    Lihat
                </a>
            </div>
        @empty
            <div class="p-8 text-center text-gray-400">
                Belum ada arsip pubik terbaru.
            </div>
        @endforelse
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Aktivitas Unduhan Terakhir</h3>
        <a href="{{ route('portal.history') }}" class="text-sm text-nu-green hover:underline">Lihat Semua</a>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($recentDownloads as $history)
            <div class="p-6 hover:bg-gray-50 transition-colors flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-gray-100 p-2 rounded text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-900">{{ $history->archive->title }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ $history->archive->archive_code }} • {{ $history->downloaded_at->diffForHumans() }}</p>
                    </div>
                </div>
                <a href="{{ route('portal.download', $history->archive) }}" class="text-gray-400 hover:text-nu-green">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                </a>
            </div>
        @empty
            <div class="p-8 text-center text-gray-400">
                Belum ada aktivitas unduhan.
            </div>
        @endforelse
    </div>
</div>
@endsection
