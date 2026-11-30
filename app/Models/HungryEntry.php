<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HungryEntry extends Model
{
    /** @use HasFactory<\Database\Factories\HungryEntryFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'date',
        'time',
        'note',
    ];

    public function getFormattedDateAttribute(): string
    {
        return \Illuminate\Support\Carbon::parse($this->date)->format('M j, Y');
    }

    public function getFormattedTimeAttribute(): string
    {
        return \Illuminate\Support\Carbon::parse($this->time)->format('g:i A');
    }
}
