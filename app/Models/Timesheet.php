<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Vendor;
use App\Models\PurchaseOrder;

class Timesheet extends Model
{
    use HasFactory;

    // JURUS SAKTI: Izinkan semua kolom diisi (kecuali ID)
    protected $guarded = ['id'];

    // Relasi ke User (Foreman)
    public function foreman()
    {
        return $this->belongsTo(User::class, 'foreman_id');
    }
    
    // Relasi ke Detail
    public function details()
    {
        return $this->hasMany(TimesheetDetail::class, 'timesheet_id');
    }
    // Relasi ke User (sebagai SPV)
    public function spv()
    {
        return $this->belongsTo(User::class, 'spv_id');
    }

    // Relasi ke User (sebagai Manager)
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Relasi ke Vendor (Vendor pemilik alat yang ada di timesheet ini)
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Relasi ke Purchase Order (PO yang diisi Manager saat approve)
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }
    protected static function boot()
    {
        parent::boot();

        // Event "deleting" untuk menghapus detail terkait saat timesheet dihapus
        static::creating(function ($model) {
            $model->qr_token = Str::random(15);
        });
    }
    public function logs()
    {
        return $this->hasMany(TimesheetLog::class)->orderBy('created_at', 'desc');
    }
}