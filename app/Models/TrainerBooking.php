<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainerBooking extends Model
{
    protected $fillable = [
    'member_id',
    'trainer_id',
    'package_type', // Add this if it's missing
    'sessions',
    'amount',
    'status',
    'payment_status',
    'start_date',
    'end_date',
    'notes',
];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer()
    {
        return $this->belongsTo(PersonalTrainer::class, 'trainer_id');
    }

    public static function generateBookingId()
    {
        $last = self::orderBy('id', 'desc')->first();
        $num  = $last ? intval(substr($last->booking_id, 4)) + 1 : 1;
        return 'BKG-' . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}