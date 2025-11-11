<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'posted_by',
    ];

    /**
     * Get the user who posted the announcement.
     */
    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }
}
