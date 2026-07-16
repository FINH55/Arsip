<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Archive extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'user_id',
        'archive_code',
        'title',
        'description',
        'sender', // Pengirim
        'recipient', // Tujuan
        'file_path',
        'date_issued',
        'visibility', // Added visibility
    ];


    // Scope for Public archives
    public function scopePublicOnly($query)
    {
        return $query->where('visibility', 'public');
    }


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dispositions()
    {
        return $this->hasMany(Disposition::class)->latest();
    }
}
