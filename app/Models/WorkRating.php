<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkRating extends Model
{
    protected $fillable = [
        'repository_work_id',
        'user_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function work()
    {
        return $this->belongsTo(RepositoryWork::class, 'repository_work_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
