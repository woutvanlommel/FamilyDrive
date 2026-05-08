<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalRuleController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households()->pluck('households.id');
        $rules = ApprovalRule::whereIn('household_id', $households)->with('household', 'user')->get();
        return view('approval-rules.index', compact('rules'));
    }

    public function create()
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households;
        $householdIds = $households->pluck('id');
        $users = User::whereHas('households', fn($q) => $q->whereIn('households.id', $householdIds))->get();
        return view('approval-rules.create', compact('households', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'user_id' => 'required|exists:users,id',
            'rule_type' => 'required|in:max_days_ahead,fixed_slots',
            'value' => 'required',
        ]);

        // Convert value to JSON
        $validated['value'] = json_encode($validated['value']);

        // Convert value to JSON
        $validated['value'] = json_decode($validated['value'], true) ?? $validated['value'];

        ApprovalRule::create($validated);

        return redirect()->route('approval-rules.index')->with('success', 'Rule created!');
    }

    public function show(ApprovalRule $rule)
    {
        $rule->load('household', 'user');
        return view('approval-rules.show', compact('rule'));
    }

    public function edit(ApprovalRule $rule)
    {
        /** @var User $user */
        $user = Auth::user();
        $households = $user->households;
        $householdIds = $households->pluck('id');
        $users = User::whereHas('households', fn($q) => $q->whereIn('households.id', $householdIds))->get();
        return view('approval-rules.edit', compact('rule', 'households', 'users'));
    }

    public function update(Request $request, ApprovalRule $rule)
    {
        $validated = $request->validate([
            'household_id' => 'required|exists:households,id',
            'user_id' => 'required|exists:users,id',
            'rule_type' => 'required|in:max_days_ahead,fixed_slots',
            'value' => 'required',
        ]);

        $validated['value'] = json_decode($validated['value'], true) ?? $validated['value'];

        $rule->update($validated);

        return redirect()->route('approval-rules.index')->with('success', 'Rule updated!');
    }

    public function destroy(ApprovalRule $rule)
    {
        $rule->delete();
        return redirect()->route('approval-rules.index')->with('success', 'Rule deleted!');
    }
}
