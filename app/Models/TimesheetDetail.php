<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Timesheet;
use App\Models\HeavyEquipment;
use App\Models\Operator;

class TimesheetDetail extends Model
{
    use HasFactory;

    // JURUS SAKTI LAGI
    protected $guarded = ['id'];

    public function timesheet()
    {
        return $this->belongsTo(Timesheet::class);
    }

    public function heavy_equipment()
    {
        return $this->belongsTo(HeavyEquipment::class, 'heavy_equipment_id');
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class, 'operator_id');
    }
}