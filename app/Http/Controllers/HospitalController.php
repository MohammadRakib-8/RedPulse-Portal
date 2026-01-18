<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hospital;
use App\Models\BloodRequest;

class HospitalController extends Controller
{
    public function dashboard()
    {
        $hospital = Hospital::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'hospital_name' => auth()->user()->name,
                'city' => 'Not Specified',
                'phone' => 'Not Specified',
                'verified' => false,
            ]
        );

        // Get all requests for this hospital with responses
        $requests = BloodRequest::where('hospital_id', $hospital->id)
                                ->with('response')
                                ->latest()
                                ->get();

        // Calculate statistics
        $totalRequests = $requests->count();
        $pendingRequests = $requests->where('status', 'pending')->count();
        $completedRequests = $requests->where('status', 'completed')->count();

        return view('hospital.dashboard', compact('hospital', 'requests', 'totalRequests', 'pendingRequests', 'completedRequests'));
    }

    public function myRequests()
    {
        $hospital = Hospital::where('user_id', auth()->id())->first();
        $requests = BloodRequest::where('hospital_id', $hospital->id)
                                ->with('response')
                                ->latest()
                                ->get();
        return view('hospital.my-requests', compact('requests', 'hospital'));
    }
}
