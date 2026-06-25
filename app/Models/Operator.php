<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    // Sesuaikan dengan nama tabel jika Laravel tidak mendeteksi otomatis
    protected $table = 'operators';

    protected $fillable = [
        'vendor_id', 
        'name', 
        'sio_number', 
        'sim_number', 
        'sio_expiry_date', 
        'phone', 
        'sim_expiry_date', 
        'is_active', // Pakai is_active sesuai tabel lu
        'sio_photo', // Tambahan untuk menyimpan path foto SIO
        'sim_photo' // Tambahan untuk menyimpan path foto SIM
    ];

    // Biar tanggalnya otomatis jadi objek Carbon
    protected $casts = [
        'sio_expiry_date' => 'date',
        'sim_expiry_date' => 'date',
        'is_active' => 'boolean', // Atau integer kalau di DB lu tinyint
    ];

    // Relasi balik ke Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}