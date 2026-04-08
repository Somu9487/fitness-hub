<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_days',
        'features',
        'is_active',
    ];

    protected $casts = [
        'features'  => 'array',
        'is_active' => 'boolean',
    ];

    public function memberships()
    {
        return $this->hasMany(Membership::class, 'plan_id');
    }

    public function getDurationLabelAttribute(): string
    {
        $days = (int) $this->duration_days;

        if ($days == 30)  return '1 Month';
        if ($days == 60)  return '2 Months';
        if ($days == 90)  return '3 Months';
        if ($days == 180) return '6 Months';
        if ($days == 365) return '1 Year';

        return $days . ' Days';
    }
}