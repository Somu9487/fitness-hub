<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::withCount('memberships')->latest()->get();
        return view('plans.index', compact('plans'));
    }

    public function create()
    {
        return view('plans.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'duration' => 'required|numeric'
    ]);

    $features = array_filter(
        explode("\n", $request->features_text)
    );

        MembershipPlan::create([
        'name' => $request->name,
        'price' => $request->price,
        'duration_days' => $request->duration,
        'description' => $request->description,
        'features' => json_encode($features),
        'is_active' => $request->has('is_active')
    ]);

    return redirect()->route('plans.index')->with('success', 'Plan created');
}

    public function show(MembershipPlan $plan)
    {
        $plan->load('memberships.member');
        return view('plans.show', compact('plan'));
    }

    public function edit(MembershipPlan $plan)
    {
        return view('plans.edit', compact('plan'));
    }

    public function update(Request $request, MembershipPlan $plan)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'price'    => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:1',
        ]);

        $features = array_filter(
            explode("\n", $request->input('features_text', ''))
        );

        $plan->update([
            'name'     => $request->name,
            'price'    => $request->price,
            'duration' => $request->duration,

            // same rule here
            'description' => $request->description ?? null,
            'features'    => json_encode(array_values($features)),
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('plans.index')
                         ->with('success', 'Plan updated successfully!');
    }

    public function destroy(MembershipPlan $plan)
    {
        $plan->delete();

        return redirect()->route('plans.index')
                         ->with('success', 'Plan deleted.');
    }
}