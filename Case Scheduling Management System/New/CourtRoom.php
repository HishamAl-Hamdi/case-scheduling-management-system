<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourtRoom extends Model
{
    use HasFactory;

    protected $table = 'court_rooms';
    // table uses default `id` primary key in migrations; keep model consistent
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
    'room_name',
    'location',
    'capacity',
    'description',
    'is_active',
    ];

    /**
     * Backwards-compatible accessor so views referencing `$room->room_id` continue to work.
     */
    public function getRoomIdAttribute()
    {
        return $this->getKey();
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'courtroom_id');
    }
}
