<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Membership extends Model
{
    protected $fillable = ['member_id', 'plan_id', 'start_date', 'end_date', 'status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status !== 'active') return 0;
        return max(0, now()->diffInDays($this->end_date, false));
    }

    public function getIsExpiredAttribute()
    {
        return Carbon::parse($this->end_date)->isPast();
    }
}