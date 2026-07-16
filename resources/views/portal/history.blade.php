@extends('layouts.portal')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Riwayat Unduhan</h1>
    <p class="text-gray-500">Log aktivitas pengunduhan dokumen Anda.</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Dokumen</th>
                    <th class="px-6 py-4 font-semibold">Kategori</th>
                    <th class="px-6 py-4 font-semibold">Waktu Unduh</th>
                    <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($histories as $history)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-800">{{ $history->archive->title }}</div>
                            <div class="text-xs text-gray-500 font-mono mt-0.5">{{ $history->archive->archive_code }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                {{ $history->archive->category->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $history->downloaded_at->format('d M Y, H:i') }} WIB
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('portal.download', $history->archive) }}" class="text-nu-green hover:underline text-sm font-medium">Download Lagi</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                            Belum ada riwayat unduhan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($histories->hasPages())
        <div class="px-6 py-4 border-t border-gray-50">
            {{ $histories->links() }}
        </div>
    @endif
</div>
@endsection
