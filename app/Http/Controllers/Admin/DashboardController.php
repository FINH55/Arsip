<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class DashboardController extends Controller
{
    public function index()
    {
        // Self-heal: Create dispositions table if missing (Fix for SQLite migration issues)
        if (!Schema::hasTable('dispositions')) {
             Schema::create('dispositions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('archive_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->text('instruction');
                $table->string('target')->nullable();
                $table->string('status')->default('pending');
                $table->date('due_date')->nullable();
                $table->timestamps();
            });
        }

        // 1. Kartu Statistik
        $totalArsip = Archive::count();
        $arsipBulanIni = Archive::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalKategori = Category::count();
        $totalUser = User::count();

        // Pimpinan Metric: Disposisi Pending (Arsip yg belum punya disposisi)
        $pendingDispositions = Archive::doesntHave('dispositions')->count();

        // 2. Grafik: Jumlah Arsip per Bulan (Tahun Ini)
        // Compatibility Fix: Use Collection grouping instead of DB::raw('MONTH()') for SQLite support
        $archivesPerMonth = Archive::whereYear('created_at', now()->year)
            ->get()
            ->groupBy(function($date) {
                return \Carbon\Carbon::parse($date->created_at)->format('n'); // 1-12
            })
            ->map(function ($row) {
                return $row->count();
            })
            ->toArray();

        // Siapkan array data untuk Chart.js (Januari - Desember)
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $archivesPerMonth[$i] ?? 0;
        }

        // 3. Stats Kategori (Pie Chart)
        $categories = Category::withCount('archives')->get();
        $categoryLabels = $categories->pluck('name');
        $categoryData = $categories->pluck('archives_count');

        // 4. Aktivitas Terbaru (5 Arsip Terakhir)
        $latestArchives = Archive::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalArsip',
            'arsipBulanIni',
            'totalKategori',
            'totalUser',
            'pendingDispositions',
            'chartData',
            'categoryLabels',
            'categoryData',
            'latestArchives'
        ));
    }
}
