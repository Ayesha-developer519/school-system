<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'body', 'audience', 'posted_by'])]
class Announcement extends Model
{
    use HasFactory;

    public function author()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    // Kisi role ke liye dikhne wali announcements: public + us role ki apni
    public function scopeVisibleTo($query, string $audience)
    {
        return $query->whereIn('audience', ['public', $audience]);
    }
}
