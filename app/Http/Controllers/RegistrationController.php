<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Registration::with(['workshop', 'participant']);

        // Filter by workshop
        if ($request->has('workshop_id') && $request->workshop_id != '') {
            $query->where('workshop_id', $request->workshop_id);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(10);
        $workshops = Workshop::all();
        $participants = Participant::all();

        return view('registrations.index', compact('registrations', 'workshops', 'participants'));
    }

    public function create()
    {
        $workshops = Workshop::all();
        $participants = Participant::all();
        return view('registrations.create', compact('workshops', 'participants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'participant_id' => 'required|exists:participants,id|unique:registrations,participant_id,NULL,id,workshop_id,' . $request->workshop_id,
            'registration_date' => 'required|date',
            'payment_status' => 'required|in:pending,paid,cancelled',
            'fee' => 'required|numeric|min:0',
            'notes' => 'nullable'
        ]);

        Registration::create($validated);

        return redirect()->route('registrations.index')
                        ->with('success', 'Registration created successfully.');
    }

    public function edit(Registration $registration)
    {
        $workshops = Workshop::all();
        $participants = Participant::all();
        return view('registrations.edit', compact('registration', 'workshops', 'participants'));
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'participant_id' => 'required|exists:participants,id|unique:registrations,participant_id,' . $registration->id . ',id,workshop_id,' . $request->workshop_id,
            'registration_date' => 'required|date',
            'payment_status' => 'required|in:pending,paid,cancelled',
            'fee' => 'required|numeric|min:0',
            'notes' => 'nullable'
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')
                        ->with('success', 'Registration updated successfully.');
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();
        return redirect()->route('registrations.index')
                        ->with('success', 'Registration deleted successfully.');
    }
}