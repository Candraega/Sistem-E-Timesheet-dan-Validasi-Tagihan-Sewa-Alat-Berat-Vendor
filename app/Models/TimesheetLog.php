<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimesheetLog extends Model
{
    protected $fillable = ['timesheet_id', 'user_id', 'action', 'notes'];

    // Relasi ke User (Siapa yang ngelakuin aksi)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Timesheet (Timesheet yang terkait)
    public function timesheet()
    {
        return $this->belongsTo(Timesheet::class);
    }
}