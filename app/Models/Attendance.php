<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['member_id', 'check_in', 'check_out', 'date', 'notes'];
    protected $casts = ['check_in' => 'datetime', 'check_out' => 'datetime'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function getDurationAttribute()
    {
        if (!$this->check_out) return 'Still in gym';
        $diff = $this->check_in->diff($this->check_out);
        return $diff->h . 'h ' . $diff->i . 'm';
    }
}