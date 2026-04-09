<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'user_id',
        'nip',
        'specialization',
        'schedule',
        'status',
    ];

    /**
     * Relasi balik ke User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}