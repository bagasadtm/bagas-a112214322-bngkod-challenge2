<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeTicket extends Model
{
    use HasFactory;

    protected $table = 'tipe_tikets';

    protected $fillable = [
        'nama',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }
}
