<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilySuggestion extends Model
{
    protected $table = 'family_suggestions';

    protected $fillable = [
        'title',
        'body',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_activate', 1);
    }

    public function scopeUnArchive($query)
    {
        return $query->whereNull('deleted_at');
    }
}
