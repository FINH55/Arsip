@extends('layouts.admin')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Tambah Pengguna</h2>
                <p class="text-gray-500 mt-1">Tambahkan pengguna baru ke sistem.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900 font-medium transition-colors">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" required placeholder="Contoh: Ahmad Fauzi">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" required placeholder="nama@email.com">
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="role" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" required>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="pimpinan" {{ old('role') == 'pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">
                            <strong>User:</strong> Hanya bisa melihat arsip publik/internal.<br>
                            <strong>Pimpinan:</strong> Akses data laporan (jika ada).<br>
                            <strong>Admin:</strong> Akses penuh sistem.
                        </p>
                    </div>

                    <div class="border-t border-gray-100 pt-6"></div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" id="password" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" required minlength="8" placeholder="Minimal 8 karakter">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-2.5 border" required minlength="8" placeholder="Ulangi password">
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-700 hover:text-gray-900 font-medium">Batal</a>
                    <button type="submit" class="bg-nu-green hover:bg-[#0096cc] text-white font-medium py-2 px-6 rounded-lg shadow-sm transition-colors">
                        Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
