<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'name',
        'max_occupancy' ,
        'status',
    ];

    // Relacion inversA
    public function rooms()
        {
            return $this->hasMany(Room::class);
        }
}
