<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingatlanoks extends Model
{
    /** @use HasFactory<\Database\Factories\IngatlanokFactory> */
    use HasFactory;
    
    protected $table = 'ingatlanoks';

    protected $fillable=[
        'kategoria_id',
        'leiras',
        'datum',
        'tehermentes',
        'ar',
        'kepUrl',
        'create_at',
        'update_at',
    ];

    public function kategorias(): BelongsTo
    {
        return $this->belongsTo(Kategorias::class, 'kategoria_id');
    }
}