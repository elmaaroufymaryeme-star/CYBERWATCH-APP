<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $rules = Rule::latest()->get();
        return view('rules.index', compact('rules'));
    }

    public function create()
    {
        return view('rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'event_type' => 'required|string',
            'threshold' => 'required|integer|min:1',
            'time_window' => 'required|integer|min:1',
            'severity' => 'required|in:low,medium,high,critical',
            'message' => 'required|string',
            'active' => 'boolean',
        ]);
        Rule::create($validated);
        return redirect()->route('rules.index')->with('success', 'Règle créée.');
    }

    public function edit(Rule $rule)
    {
        return view('rules.edit', compact('rule'));
    }

    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'event_type' => 'required|string',
            'threshold' => 'required|integer|min:1',
            'time_window' => 'required|integer|min:1',
            'severity' => 'required|in:low,medium,high,critical',
            'message' => 'required|string',
            'active' => 'boolean',
        ]);
        $rule->update($validated);
        return redirect()->route('rules.index')->with('success', 'Règle mise à jour.');
    }

    public function destroy(Rule $rule)
    {
        $rule->delete();
        return redirect()->route('rules.index')->with('success', 'Règle supprimée.');
    }
}