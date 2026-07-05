<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Participant::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('participant_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $participants = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('participants.index', compact('participants'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'participant_id' => 'required|unique:participants',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|unique:participants',
            'phone' => 'nullable|max:20',
            'organization' => 'nullable|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        $validated['user_id'] = auth()->id();
        Participant::create($validated);

        return redirect()->route('participants.index')
                        ->with('success', 'Participant created successfully.');
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'participant_id' => 'required|unique:participants,participant_id,' . $participant->id,
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|unique:participants,email,' . $participant->id,
            'phone' => 'nullable|max:20',
            'organization' => 'nullable|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        $participant->update($validated);

        return redirect()->route('participants.index')
                        ->with('success', 'Participant updated successfully.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->route('participants.index')
                        ->with('success', 'Participant deleted successfully.');
    }

    public function show(Participant $participant)
    {
        return redirect()->route('participants.index')
                        ->with('info', 'View page is disabled.');
    }
}