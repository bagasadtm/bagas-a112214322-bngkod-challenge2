<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'tipe_ticket_id',
        'harga',
        'stok',
    ];

    public function events()
    {
        return $this->belongsTo(Event::class);
    }

    public function tipeTicket()
    {
        return $this->belongsTo(TipeTicket::class);
    }

    public function detailOrders()
    {
        return $this->belongsTo(DetailOrder::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders')->withPivot('jumlah', 'subtotal_harga');
    }
}
