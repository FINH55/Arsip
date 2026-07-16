@extends('layouts.admin')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.archives.index') }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="text-2xl font-bold text-gray-800">Detail Arsip</h2>
            </div>
            
            <div class="flex gap-3">
                 <a href="{{ route('admin.archives.edit', $archive) }}" class="bg-blue-50 text-blue-700 border border-blue-200 hover:bg-[#0096cc] font-medium py-2 px-4 rounded-lg flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Edit
                </a>
                <a href="{{ Storage::url($archive->file_path) }}" target="_blank" class="bg-nu-green hover:bg-[#0096cc] text-white font-medium py-2 px-4 rounded-lg shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download File
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 md:p-8 space-y-8">
                <!-- Header Info -->
                <div class="text-center border-b pb-8">
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-nu-green mb-3 border border-green-100">
                        {{ $archive->category->name }}
                    </span>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $archive->title }}</h1>
                    <p class="text-gray-500 font-mono text-lg">{{ $archive->archive_code }}</p>
                </div>

                <!-- Detail Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Tanggal Dokumen</h4>
                        <p class="text-lg text-gray-800 font-medium">{{ \Carbon\Carbon::parse($archive->date_issued)->isoFormat('dddd, D MMMM Y') }}</p>
                    </div>

                    @if($archive->sender || $archive->recipient)
                    <div>
                        <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Informasi Surat</h4>
                        @if($archive->sender)
                            <div class="mb-2">
                                <span class="text-xs text-gray-500 block">Pengirim</span>
                                <span class="text-gray-800 font-medium">{{ $archive->sender }}</span>
                            </div>
                        @endif
                        @if($archive->recipient)
                            <div>
                                <span class="text-xs text-gray-500 block">Tujuan</span>
                                <span class="text-gray-800 font-medium">{{ $archive->recipient }}</span>
                            </div>
                        @endif
                    </div>
                    @endif

                    <div>
                        <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Diunggah Oleh</h4>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-500">
                                {{ substr($archive->user->name ?? 'A', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-gray-800 font-medium">{{ $archive->user->name ?? 'System' }}</p>
                                <p class="text-xs text-gray-500">{{ $archive->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                @if($archive->description)
                    <div class="bg-gray-50 rounded-lg p-6 border border-gray-100">
                        <h4 class="text-sm font-semibold text-gray-600 mb-3">Keterangan / Deskripsi</h4>
                        <p class="text-gray-700 leading-relaxed">{{ $archive->description }}</p>
                    </div>
                @endif
                <!-- Disposition Section -->
                <div class="border-t border-gray-100 pt-8 mt-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <svg class="w-6 h-6 text-nu-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        Disposisi / Instruksi Pimpinan
                    </h3>

                    <!-- List Disposisi -->
                    <div class="space-y-4 mb-8">
                        @forelse($archive->dispositions as $disposition)
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 relative">
                                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="font-bold text-gray-800">{{ $disposition->user->name }}</span>
                                            <span class="text-xs text-gray-500">{{ $disposition->created_at->format('d M Y H:i') }}</span>
                                            @if($disposition->status == 'completed')
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">SELESAI</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">PENDING</span>
                                            @endif
                                        </div>
                                        <p class="text-gray-800 mb-1 font-medium">"{{ $disposition->instruction }}"</p>
                                        <div class="text-sm text-gray-600 flex flex-wrap gap-4">
                                            @if($disposition->target)
                                                <span><span class="font-semibold">Tujuan:</span> {{ $disposition->target }}</span>
                                            @endif
                                            @if($disposition->due_date)
                                                <span class="{{ $disposition->due_date < now() && $disposition->status == 'pending' ? 'text-red-600 font-bold' : '' }}">
                                                    <span class="font-semibold">Batas Waktu:</span> {{ $disposition->due_date->format('d M Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="flex items-center gap-2">
                                        @if($disposition->status == 'pending' && !auth()->user()->isPimpinan())
                                            <form action="{{ route('admin.dispositions.update', $disposition) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="text-xs bg-green-600 hover:bg-[#0096cc] text-white px-3 py-1.5 rounded shadow-sm transition-colors" title="Tandai Selesai">
                                                    ✔ Tandai Selesai
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if(auth()->user()->isPimpinan())
                                            <form action="{{ route('admin.dispositions.destroy', $disposition) }}" method="POST" onsubmit="return confirm('Hapus disposisi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 p-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 bg-gray-50 rounded-lg text-center border-2 border-dashed border-gray-200">
                                <p class="text-gray-500 italic">Belum ada catatan disposisi.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Form Input Disposisi (Khusus Pimpinan) -->
                    @if(auth()->user()->isPimpinan())
                        <div class="bg-white rounded-lg border-2 border-nu-green/20 p-6 shadow-sm">
                            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-nu-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Tambah Instruksi Disposisi
                            </h4>
                            <form action="{{ route('admin.dispositions.store', $archive) }}" method="POST">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Instruksi / Perintah <span class="text-red-500">*</span></label>
                                        <textarea name="instruction" rows="3" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 p-2.5 border placeholder-gray-400" placeholder="Contoh: Segera tindak lanjuti dan koordinasi dengan Kaprodi..."></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Diteruskan Kepada (Opsional)</label>
                                        <input type="text" name="target" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 p-2.5 border" placeholder="Misal: Sekretaris, Kaprodi">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Batas Waktu (Opsional)</label>
                                        <input type="date" name="due_date" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 p-2.5 border">
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="bg-nu-green hover:bg-[#0096cc] text-white font-medium py-2 px-6 rounded-lg shadow-sm transition-colors">
                                        Kirim Disposisi
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Preview Frame (If PDF) -->
            @if(Str::endsWith($archive->file_path, '.pdf'))
                <div class="bg-gray-800 p-4">
                    <div class="flex items-center justify-between text-white/80 mb-2 px-2">
                        <span class="text-sm font-medium">Document Preview</span>
                    </div>
                    <iframe src="{{ Storage::url($archive->file_path) }}" class="w-full h-[600px] rounded bg-white" frameborder="0"></iframe>
                </div>
            @else
                 <div class="bg-gray-50 p-12 text-center border-t border-gray-100">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    <p class="text-gray-600 mb-4">Preview tidak tersedia untuk format file ini.</p>
                    <a href="{{ Storage::url($archive->file_path) }}" class="text-nu-green font-medium hover:underline">Download file untuk melihat</a>
                </div>
            @endif
        </div>
    </div>
@endsection
