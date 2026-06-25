<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storing extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Cast kolom datetime supaya langsung jadi Carbon
    protected $casts = [
        'breakdown_time' => 'datetime',
        'end_time'       => 'datetime',
    ];

    // 1. Relasi ke Alat Berat
    public function heavy_equipment()
    {
        return $this->belongsTo(HeavyEquipment::class, 'heavy_equipment_id');
    }

    // 2. Relasi ke Foreman yang melaporkan
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }
}