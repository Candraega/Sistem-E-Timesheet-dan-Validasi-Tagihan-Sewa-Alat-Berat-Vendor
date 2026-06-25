<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Relasi: PO ini milik Vendor mana.
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    /**
     * Relasi: PO ini digunakan di Timesheet mana saja.
     */
    public function timesheets()
    {
        return $this->hasMany(Timesheet::class, 'purchase_order_id');
    }
}
