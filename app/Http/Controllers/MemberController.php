<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\Payment;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('activeMembership.plan');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('member_id', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(15);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        $plans = MembershipPlan::all();
        return view('members.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:members',
            'phone'       => 'required|string|max:15',
            'gender'      => 'required|in:male,female,other',
            'joined_date' => 'required|date',
            'plan_id'     => 'nullable|exists:membership_plans,id',
        ]);

        $member = Member::create([
            'member_id'         => Member::generateMemberId(),
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'gender'            => $request->gender,
            'dob'               => $request->dob,
            'blood_group'       => $request->blood_group,
            'emergency_contact' => $request->emergency_contact,
            'address'           => $request->address,
            'joined_date'       => $request->joined_date,
            'status'            => 'active',
        ]);

        if ($request->plan_id) {
            $plan  = MembershipPlan::findOrFail($request->plan_id);
            $start = now();
            $end   = $start->copy()->addDays($plan->duration_days);

            $membership = Membership::create([
                'member_id'          => $member->id,
                'plan_id'            => $plan->id,
                'membership_plan_id' => $plan->id,   // support both column names
                'start_date'         => $start,
                'end_date'           => $end,
                'status'             => 'active',
            ]);

            Payment::create([
                'invoice_no'     => Payment::generateInvoiceNo(),
                'member_id'      => $member->id,
                'membership_id'  => $membership->id,
                'amount'         => $plan->price,
                'paid_amount'    => 0,
                'payment_method' => $request->payment_method ?? 'cash',
                'status'         => 'pending',
                'due_date'       => now(),
            ]);
        }

        return redirect()->route('members.show', $member)
                         ->with('success', 'Member added successfully!');
    }

    public function show(Member $member)
    {
        $member->load([
            'activeMembership.plan', // ✅ ensure relation loaded
            'memberships.plan',
            'payments',
            'attendances' => fn($q) => $q->latest()->take(10)
        ]);
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $plans = MembershipPlan::all();
        return view('members.edit', compact('member', 'plans'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:members,email,' . $member->id,
            'phone'       => 'required|string|max:15',
            'gender'      => 'required|in:male,female,other',
            'joined_date' => 'required|date',
        ]);

        $member->update([
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'gender'            => $request->gender,
            'dob'               => $request->dob,
            'blood_group'       => $request->blood_group,
            'emergency_contact' => $request->emergency_contact,
            'address'           => $request->address,
            'joined_date'       => $request->joined_date,
            'status'            => $request->status ?? $member->status,
        ]);

        return redirect()->route('members.show', $member)
                         ->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')
                         ->with('success', 'Member deleted.');
    }

    public function memberCard(Member $member)
    {
        $member->load('activeMembership.plan');
        return view('members.card', compact('member'));
    }
}