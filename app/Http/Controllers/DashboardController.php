<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWorkshops = Workshop::count();
        $totalParticipants = Participant::count();
        $totalRegistrations = Registration::count();
        $upcomingWorkshops = Workshop::where('start_date', '>=', now())
                                    ->orderBy('start_date')
                                    ->limit(5)
                                    ->get();

        return view('dashboard', compact(
            'totalWorkshops',
            'totalParticipants',
            'totalRegistrations',
            'upcomingWorkshops'
        ));
    }
}