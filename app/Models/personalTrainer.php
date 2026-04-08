<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalTrainer extends Model
{
    protected $fillable = [
        'trainer_id', 'name', 'email', 'phone', 'specialization',
        'bio', 'photo', 'price_per_session', 'price_per_month',
        'experience_years', 'certifications', 'status',
    ];

    protected $casts = [
        'certifications' => 'array',
    ];

    public function bookings()
    {
        $bookings = TrainerBooking::with(['member', 'trainer'])->latest()->get();
        return view('trainers.bookings', compact('bookings'));
    }

    public function activeBookings()
    {
        return $this->hasMany(TrainerBooking::class, 'trainer_id')
                    ->where('status', 'confirmed');
    }

    public static function generateTrainerId()
    {
        $last = self::orderBy('id', 'desc')->first();
        $num  = $last ? intval(substr($last->trainer_id, 3)) + 1 : 1;
        return 'PT-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function browse()
    {
        $trainers = PersonalTrainer::where('is_active', true)->get();
        $members = Member::all();

        return view('trainers.browse', compact('trainers', 'members'));
    }

    public function showBooking($trainer)
    {
        $trainer = PersonalTrainer::findOrFail($trainer);
        $members = Member::all();

        return view('trainers.bookings', compact('trainer', 'members'));
    }
    public function cancelBooking($id)
    {
        $booking = TrainerBooking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking has been cancelled successfully.');
    }
}