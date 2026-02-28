<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'reserved_date',
        'reservation_expires',
        'status',
        'queue_position',
        'notes'
    ];

    protected $casts = [
        'reserved_date' => 'datetime',
        'reservation_expires' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
