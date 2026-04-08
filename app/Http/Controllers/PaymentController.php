<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Member;
use App\Models\Membership;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('member')->latest();

        if ($request->input('status')) $query->where('status', $request->input('status'));
        if ($request->input('method')) $query->where('payment_method', $request->input('method'));
        if ($request->input('month'))  $query->whereMonth('created_at', $request->input('month'));

        $payments = $query->paginate(20);
        $totalCollected = Payment::where('status', 'paid')->sum('amount');
        $pendingAmount  = Payment::where('status', 'pending')->sum('amount');

        return view('payments.index', compact('payments', 'totalCollected', 'pendingAmount'));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->get();
        $plans   = MembershipPlan::where('is_active', true)->get();
        return view('payments.create', compact('members', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id'      => 'required|exists:members,id',
            'amount'         => 'required|numeric|min:0',
            'payment_method' => 'required',
            'status'         => 'required',
        ]);

        $payment = Payment::create([
            ...$request->except(['_token', 'plan_id']),
            'invoice_no' => Payment::generateInvoiceNo(),
            'paid_date'  => $request->status === 'paid' ? now() : null,
        ]);

        // If creating new membership with payment
        if ($request->plan_id && $request->status === 'paid') {
            $plan = MembershipPlan::findOrFail($request->plan_id);
            $membership = Membership::create([
                'member_id'  => $request->member_id,
                'plan_id'    => $plan->id,
                'start_date' => now(),
                'end_date'   => now()->addDays($plan->duration_days),
                'status'     => 'active',
            ]);
            $payment->update(['membership_id' => $membership->id]);
        }

        return redirect()->route('payments.show', $payment)->with('success', 'Payment recorded!');
    }

    public function show(Payment $payment)
    {
        $payment->load('member', 'membership.plan');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $members = Member::all();
        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0',
            'payment_method' => 'required',
            'status'         => 'required',
        ]);

        $data = $request->except(['_token', '_method']);
        if ($request->status === 'paid' && !$payment->paid_date) {
            $data['paid_date'] = now();
        }

        $payment->update($data);
        return redirect()->route('payments.show', $payment)->with('success', 'Payment updated!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }

    public function markPaid(Payment $payment)
    {
        $payment->update([
            'status'     => 'paid',
            'paid_amount'=> $payment->net_amount,
            'paid_date'  => now(),
        ]);
        return back()->with('success', 'Payment marked as paid!');
    }

    public function memberPayments(Member $member)
    {
        $payments = $member->payments()->with('membership.plan')->latest()->get();
        return view('payments.member', compact('member', 'payments'));
    }
}