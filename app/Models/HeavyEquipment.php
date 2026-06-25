<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeavyEquipment extends Model
{
    use HasFactory;

    // 1. Ini yang tadi kita fix (biar nama tabelnya benar)
    protected $table = 'heavy_equipments'; 
    
    protected $guarded = ['id'];

    // 2. INI YANG KURANG TADI (Relasi ke Vendor)
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Tambahan: Relasi ke Project (buat jaga-jaga nanti butuh)
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}