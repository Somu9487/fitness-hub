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

    $features = array_filter(array_map('trim', explode("\n", $request->input('features_text', ''))));

    $plan = MembershipPlan::create([
        'name' => $request->name,
        'price' => $request->price,
        'duration_days' => $request->duration,
        'description' => $request->description,
        'features' => json_encode(array_values($features)),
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

    public function update(Request $request, $id)
{
    // 1. Validation
    $request->validate([
        'name'     => 'required|string|max:100',
        'price'    => 'required|numeric|min:0',
        'duration' => 'required|numeric|min:1',
    ]);

    // 2. Find the Plan
    $plan = MembershipPlan::findOrFail($id);

    // 3. Features Processing (Cleanup empty lines and trim spaces)
    // Blade se 'features' field aa rahi hai, usse array banayenge
    $featuresRaw = $request->input('features', $request->input('features_text', ''));
    $featuresArray = array_values(array_filter(array_map('trim', explode("\n", $featuresRaw))));

    // 4. Update Data
    $plan->name = $request->name;
    $plan->price = $request->price;
    $plan->duration = $request->duration; // Agar column name duration_days hai toh yahan change karein
    $plan->description = $request->description;
    
    // IMPORTANT: Agar Model mein 'casts' hai toh direct array dein, warna json_encode karein
    $plan->features = $featuresArray; 

    // 5. Checkbox/Toggle Logic
    $plan->is_active = $request->has('is_active') ? 1 : 0;

    $plan->save();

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