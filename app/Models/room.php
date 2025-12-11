<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\RoomType;


class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'floor',
        'status',
        'room_type_id',
        'notes',
    ];

    public function roomType(){
        return $this->belongsTo(RoomType::class);
    }
}
