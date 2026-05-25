<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'borrowing_id',
        'returned_at',
        'is_late',
        'late_days',
        'fine',
        'note',
    ];

    protected $casts = [
        'returned_at' => 'date',
        'is_late' => 'boolean',
        'late_days' => 'integer',
        'fine' => 'decimal:2',
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}
