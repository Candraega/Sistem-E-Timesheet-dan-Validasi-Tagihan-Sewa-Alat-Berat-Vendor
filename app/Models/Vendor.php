<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function users()
    {
        return $this->hasMany(User::class, 'vendor_id');
    }

    public function operators()
    {
        return $this->hasMany(Operator::class, 'vendor_id');
    }

    /**
     * Relasi ke alat berat (HeavyEquipment) yang dimiliki vendor ini.
     */
    public function heavyEquipments()
    {
        return $this->hasMany(HeavyEquipment::class, 'vendor_id');
    }

    /**
     * Relasi ke semua Purchase Order (PO) milik vendor ini.
     */
    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'vendor_id');
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class, 'vendor_id');
    }

    public function recapDocuments()
    {
        return $this->hasMany(RecapDocument::class, 'vendor_id');
    }
}
