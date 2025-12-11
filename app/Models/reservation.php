<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Service;

class reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'customer_id',
        'check_in_date',
        'check_out_date',
        'base_price',
        'status',
        'notes',
    ];

    public function room(){
        return $this->belongsTo(Room::class);
    }

    public function customer(){
        return $this->belongsTo(Customer::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'reservation_service')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
