@extends('layouts.admin')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Log Aktivitas</h2>
            <p class="text-gray-500 mt-1">Riwayat aktivitas pengguna dalam sistem.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                    <th class="px-6 py-4">Waktu</th>
                    <th class="px-6 py-4">User</th>
                    <th class="px-6 py-4">Aksi</th>
                    <th class="px-6 py-4">Subject</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4 text-right">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-600 text-sm whitespace-nowrap">
                            {{ $log->created_at->format('d M Y H:i:s') }}
                            <div class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-800">{{ $log->user->name ?? 'User Terhapus' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'CREATE' => 'bg-green-100 text-green-800',
                                    'UPDATE' => 'bg-blue-100 text-blue-800',
                                    'DELETE' => 'bg-red-100 text-red-800',
                                    'LOGIN' => 'bg-gray-100 text-gray-800',
                                ];
                                $color = $colors[$log->action] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $color }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-gray-600">
                            {{ Str::limit($log->subject, 30) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $log->description ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-right text-xs text-gray-400 font-mono">
                            {{ $log->ip_address }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            Belum ada aktivitas tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
