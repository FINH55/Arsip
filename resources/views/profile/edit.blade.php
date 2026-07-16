@extends('layouts.portal')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Profil</h1>
        <p class="text-gray-500">Perbarui informasi akun dan kata sandi Anda.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('portal.profile.update') }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-3 border">
                    @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required 
                        class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-3 border">
                    @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <hr class="border-gray-100 my-6">

                <!-- Password (Optional) -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-gray-400 font-normal">(Kosongkan jika tidak ingin mengubah)</span></label>
                    <input type="password" name="password" id="password" 
                        class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-3 border">
                    @error('password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                        class="w-full rounded-lg border-gray-300 focus:border-nu-green focus:ring focus:ring-green-200 transition shadow-sm p-3 border">
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-nu-green hover:bg-[#0096cc] text-white font-bold py-3 px-8 rounded-lg transition-colors shadow-lg shadow-blue-900/10">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
