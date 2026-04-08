<?php

namespace App\Http\Controllers;

use App\Models\PersonalTrainer;
use App\Models\TrainerBooking;
use App\Models\Member;
use Illuminate\Http\Request;

class PersonalTrainerController extends Controller
{
    // ── Admin: List all trainers ──────────────────────────────────────────────
    public function index()
    {
        $trainers = PersonalTrainer::all();
        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('trainers.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:personal_trainers,email',
        'phone' => 'required',
    ]);

    $certs = json_encode([$request->certifications]);

    PersonalTrainer::create([
        'trainer_id'        => $this->generateTrainerId(),
        'name'              => $request->name,
        'email'             => $request->email,
        'phone'             => $request->phone,
        'specialization'    => $request->specialization,
        'bio'               => $request->bio,
        'price_per_session' => $request->price_per_session,
        'price_per_month'   => $request->price_per_month,
        'experience_years'  => $request->experience ?? 0,
        'certifications'    => $certs,
        'status'            => $request->has('is_active') ? 'active' : 'inactive',
    ]);

    return redirect()->route('trainers.index')
                     ->with('success', 'Trainer added successfully!');
}

    public function show(PersonalTrainer $trainer)
    {
        $trainer->load('bookings.member');
        return view('trainers.show', compact('trainer'));
    }

    public function edit(PersonalTrainer $trainer)
    {
        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, PersonalTrainer $trainer)
    {
        $request->validate([
            'name'              => 'required|string|max:100',
            'email'             => 'required|email|unique:personal_trainers,email,' . $trainer->id,
            'phone'             => 'required|string|max:15',
            'price_per_session' => 'required|numeric|min:0',
            'price_per_month'   => 'required|numeric|min:0',
        ]);

        $certs = array_values(array_filter(
            explode("\n", $request->input('certifications_text', ''))
        ));

        $trainer->update([
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'specialization'    => $request->specialization,
            'bio'               => $request->bio,
            'price_per_session' => $request->price_per_session,
            'price_per_month'   => $request->price_per_month,
            'experience_years'  => $request->experience_years ?? 0,
            'certifications'    => $certs,
            'status'            => $request->has('status') ? 'active' : 'inactive',
        ]);

        return redirect()->route('trainers.index')
                         ->with('success', 'Trainer updated!');
    }

    public function destroy(PersonalTrainer $trainer)
    {
        $trainer->delete();
        return redirect()->route('trainers.index')
                         ->with('success', 'Trainer deleted.');
    }

    // ── Public: Members browse trainers & book ────────────────────────────────
    public function browse()
    {
        $trainers = PersonalTrainer::where('is_active', true)->get();
        $members  = Member::where('status', 'active')->orderBy('name')->get();
        return view('trainers.browse', compact('trainers', 'members'));
    }

    // ── Bookings ──────────────────────────────────────────────────────────────
    public function bookings()
    {
         $bookings = TrainerBooking::with(['member','trainer'])
         ->latest()
         ->get();

        return view('trainers.bookings', compact('bookings'));
    }

    public function book(Request $request)
    {
        $request->validate([
            'member_id'    => 'required|exists:members,id',
            'trainer_id'   => 'required|exists:personal_trainers,id',
            'package_type' => 'required|in:per_session,monthly',
            'sessions'     => 'nullable|integer|min:1',
            'start_date'   => 'required|date',
        ]);

        $trainer = PersonalTrainer::findOrFail($request->trainer_id);

        if ($request->package_type === 'monthly') {
            $amount   = $trainer->price_per_month;
            $endDate  = \Carbon\Carbon::parse($request->start_date)->addDays(30);
            $sessions = 0;
        } else {
            $sessions = (int) $request->sessions; // 👈 convert to integer

$startDate = \Carbon\Carbon::parse($request->start_date);

$type = $request->package_type ?? 'session';

$sessions = (int) ($request->sessions ?? 1);

if ($type === 'monthly') {
    $endDate = $startDate->copy()->addMonth();
    $amount = $trainer->price_per_month;
} else {
    $endDate = $startDate->copy()->addDays($sessions);
    $amount = $trainer->price_per_session * $sessions;
}
        }

        $booking = TrainerBooking::create([
            //'booking_id'     => TrainerBooking::generateBookingId(),
            'member_id'      => $request->member_id,
            'trainer_id'     => $request->trainer_id,
            'package_type'   => $request->package_type,
            'sessions'       => $sessions,
            'amount'         => $amount,
            'status'         => 'confirmed',
            'payment_status' => 'pending',
            'date'           => $startDate, 
            'start_date'     => $request->start_date,
            'end_date'       => $endDate,
            'notes'          => $request->notes,
        ]);

        return redirect()->route('trainers.bookings')
                         ->with('success', "Booking {$booking->booking_id} confirmed!");
    }

    public function markPaid(TrainerBooking $booking)
    {
        $booking->update(['payment_status' => 'paid']);
        return back()->with('success', 'Payment marked as paid!');
    }

    public function cancelBooking(TrainerBooking $booking)
    {
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    private function generateTrainerId()
    {
        $lastTrainer = PersonalTrainer::orderBy('id', 'desc')->first();

        if (!$lastTrainer) {
            return 'PT-0001';
        }

        // Extract number from last ID
        $lastId = $lastTrainer->trainer_id; // PT-0003
        $number = (int) str_replace('PT-', '', $lastId);

        // Increment
        $newNumber = $number + 1;

        // Format with leading zeros
        return 'PT-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    private function generateBookingId()
    {
        $last = TrainerBooking::latest()->first();

        if (!$last) {
            return 'BKG-0001';
        }

        $number = (int) substr($last->booking_id, 4) + 1;

        return 'BKG-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    public function cancel($id)
    {
        $booking = TrainerBooking::find($id);

        if (!$booking) {
            return back()->with('error', 'Booking not found');
        }

        $booking->status = 'cancelled';
        $booking->save();

        return back()->with('success', 'Booking cancelled successfully!');
    }
}