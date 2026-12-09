<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepositoryWork extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'author_name',
        'genre',
        'cover_path',
        'pdf_path',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    protected $hidden = ['pdf_path'];

    protected $appends = ['cover_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function ratings()
    {
        return $this->hasMany(WorkRating::class);
    }

    public function winningEvents()
    {
        return $this->hasMany(LiteracyEvent::class, 'winner_work_id');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path
            ? asset('storage/' . $this->cover_path)
            : null;
    }
}
