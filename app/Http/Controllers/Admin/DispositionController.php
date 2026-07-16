<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Archive;
use App\Models\Disposition;
use App\Helpers\Logger;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DispositionController extends Controller
{
    public function store(Request $request, Archive $archive)
    {
        // Self-fix: Ensure table exists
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

        if (!auth()->user()->isPimpinan()) {
            abort(403, 'Hanya Pimpinan yang dapat membuat disposisi.');
        }

        $validated = $request->validate([
            'instruction' => 'required|string',
            'target' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $disposition = new Disposition($validated);
        $disposition->archive_id = $archive->id;
        $disposition->user_id = auth()->id();
        $disposition->save();

        Logger::log('CREATE', 'Disposisi: ' . $archive->archive_code, 'Instruksi: ' . $validated['instruction']);

        return redirect()->route('admin.archives.show', $archive)
            ->with('success', 'Disposisi berhasil ditambahkan.');
    }

    public function update(Request $request, Disposition $disposition)
    {
        // Allow admin/staff to mark as completed
        $validated = $request->validate([
            'status' => 'required|in:pending,completed',
        ]);

        $disposition->update($validated);

        Logger::log('UPDATE', 'Disposisi: ' . $disposition->archive->archive_code, 'Status: ' . $validated['status']);

        return back()->with('success', 'Status disposisi diperbarui.');
    }
    
    public function destroy(Disposition $disposition)
    {
        if (!auth()->user()->isPimpinan()) {
            abort(403);
        }
        
        $disposition->delete();
        Logger::log('DELETE', 'Disposisi dihapus', 'Oleh Pimpinan');
        
        return back()->with('success', 'Disposisi dihapus.');
    }
}
