<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id', 'name', 'email', 'phone', 'dob', 'gender',
        'address', 'emergency_contact', 'blood_group', 'photo',
        'status', 'joined_date'
    ];

    protected $casts = ['dob' => 'date', 'joined_date' => 'date'];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMembership()
    {
        return $this->hasOne(Membership::class)
        ->where('status', 'active')
        ->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance()
    {
        return $this->hasOne(Attendance::class)->whereDate('check_in', today());
    }

    public function isCheckedIn()
    {
        return $this->todayAttendance()->whereNull('check_out')->exists();
    }

    public static function generateMemberId()
    {
        $last = self::orderBy('id', 'desc')->first();
        $num = $last ? intval(substr($last->member_id, 3)) + 1 : 1;
        return 'GYM' . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}