<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrowed_at',
        'deadline_at',
        'approved_at',
        'status',
        'return_status',
        'return_requested_at',
        'note',
    ];

    protected $casts = [
        'borrowed_at' => 'date',
        'deadline_at' => 'date',
        'approved_at' => 'datetime',
        'return_requested_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function returnRecord()
    {
        return $this->hasOne(BookReturn::class);
    }
}
