<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'status',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
    ];

    /**
     * Scope: hanya FAQ yang sudah dijawab.
     */
    public function scopeAnswered($query)
    {
        return $query->where('status', 'answered');
    }

    /**
     * Scope: hanya FAQ yang belum dijawab (pending).
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
