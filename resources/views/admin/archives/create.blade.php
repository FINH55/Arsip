@extends('layouts.admin')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin.archives.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="text-2xl font-bold text-gray-800">Upload Arsip Baru</h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.archives.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="archive_code" class="block text-sm font-medium text-gray-700 mb-2">Nomor Surat/Kode Arsip <span class="text-red-500">*</span></label>
                            <input type="text" name="archive_code" id="archive_code" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" placeholder="Contoh: 001/FST/V/2024">
                        </div>
                        <div>
                            <label for="date_issued" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dokumen <span class="text-red-500">*</span></label>
                            <input type="date" name="date_issued" id="date_issued" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="sender" class="block text-sm font-medium text-gray-700 mb-2">Pengirim (Asal Surat)</label>
                            <input type="text" name="sender" id="sender" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" placeholder="Contoh: Kemendikbud, Dinas Pendidikan...">
                            <p class="text-xs text-gray-500 mt-1">Isi jika ini adalah Surat Masuk.</p>
                        </div>
                        <div>
                            <label for="recipient" class="block text-sm font-medium text-gray-700 mb-2">Tujuan (Penerima)</label>
                            <input type="text" name="recipient" id="recipient" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" placeholder="Contoh: Rektor UNU, Dekan FST...">
                            <p class="text-xs text-gray-500 mt-1">Isi jika ini adalah Surat Keluar.</p>
                        </div>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Dokumen <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" placeholder="Contoh: SK Dekan FST Tahun 2024">
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="visibility" class="block text-sm font-medium text-gray-700 mb-2">Visibilitas <span class="text-red-500">*</span></label>
                        <select name="visibility" id="visibility" required class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border">
                            <option value="private">Rahasia (Private) - Hanya Admin/Pimpinan</option>
                            <option value="public">Publik - Bisa dilihat semua user</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Pilih "Publik" jika dokumen ini boleh diakses oleh mahasiswa/dosen umum.</p>
                    </div>

                    <div>

                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi/Keterangan</label>
                        <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" placeholder="Ringkasan isi dokumen..."></textarea>
                    </div>

                    <div>
                        <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Upload File (PDF/Word) <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:bg-gray-50 transition-colors cursor-pointer group relative">
                            <input type="file" name="file" id="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".pdf,.doc,.docx" required onchange="updateFileName(this)">
                            <div class="space-y-1 text-center" id="file-upload-text-container">
                                <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-nu-green transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <span class="font-medium text-nu-green hover:text-green-500" id="file-name-display">Upload a file</span>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500" id="file-info-display">PDF, DOC, DOCX up to 10MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4">
                        <a href="{{ route('admin.archives.index') }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-colors">Batal</a>
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-nu-green text-white font-medium hover:bg-[#0096cc] transition-colors shadow-sm">Simpan Arsip</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileName = input.files[0]?.name;
            const label = document.getElementById('file-name-display');
            const info = document.getElementById('file-info-display');
            const container = input.closest('.group'); // The dashed border container
            
            if (fileName) {
                label.textContent = fileName;
                label.classList.add('font-bold');
                info.textContent = 'File siap diupload';
                info.classList.add('text-green-600', 'font-medium');
                
                // Add visual styling to container
                if(container) {
                    container.classList.add('border-nu-green', 'bg-green-50');
                    container.classList.remove('border-gray-300');
                }
            } else {
                label.textContent = 'Upload a file';
                label.classList.remove('font-bold');
                info.textContent = 'PDF, DOC, DOCX up to 10MB';
                info.classList.remove('text-green-600', 'font-medium');
                
                if(container) {
                    container.classList.remove('border-nu-green', 'bg-green-50');
                    container.classList.add('border-gray-300');
                }
            }
        }
    </script>
@endsection
