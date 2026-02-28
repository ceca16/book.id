<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = [
        'borrowing_id',
        'user_id',
        'amount',
        'days_overdue',
        'fine_date',
        'status',
        'paid_date',
        'notes'
    ];

    protected $casts = [
        'fine_date' => 'datetime',
        'paid_date' => 'datetime'
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
