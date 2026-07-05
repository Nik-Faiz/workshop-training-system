<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Workshop::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('workshop_code', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $workshops = $query->orderBy('start_date', 'desc')->paginate(10);
        return view('workshops.index', compact('workshops'));
    }

    public function create()
    {
        return view('workshops.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workshop_code' => 'required|unique:workshops',
            'title' => 'required|max:255',
            'description' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'venue' => 'required|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:pending,ongoing,completed'
        ]);

        Workshop::create($validated);

        return redirect()->route('workshops.index')
                        ->with('success', 'Workshop created successfully.');
    }

    public function edit(Workshop $workshop)
    {
        return view('workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'workshop_code' => 'required|unique:workshops,workshop_code,' . $workshop->id,
            'title' => 'required|max:255',
            'description' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'venue' => 'required|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:pending,ongoing,completed'
        ]);

        $workshop->update($validated);

        return redirect()->route('workshops.index')
                        ->with('success', 'Workshop updated successfully.');
    }

    public function destroy(Workshop $workshop)
    {
        $workshop->delete();
        return redirect()->route('workshops.index')
                        ->with('success', 'Workshop deleted successfully.');
    }
}