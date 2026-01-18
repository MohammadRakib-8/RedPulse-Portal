<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Hospital;
use Illuminate\Support\Facades\Mail;
use App\Mail\BloodRequestMail;

class BloodRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'blood_group' => 'required',
            'units' => 'required|integer|min:1',
            'city' => 'required',
        ]);

        $hospital = Hospital::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'hospital_name' => auth()->user()->name,
                'city' => $request->city,
                'phone' => 'Not Specified',
                'verified' => false,
            ]
        );

        $bloodRequest = BloodRequest::create([
            'hospital_id' => $hospital->id,
            'blood_group' => $request->blood_group,
            'units' => $request->units,
            'city' => $request->city,
        ]);

        // Matching donors
        $donors = Donor::where('blood_group', $request->blood_group)
            ->where('city', $request->city)
            ->get();

        foreach ($donors as $donor) {
            Mail::to($donor->user->email)->send(new BloodRequestMail($bloodRequest));
        }

        return response()->json([
            'success' => true,
            'message' => 'Blood request created successfully. Matching donors notified.',
            'data' => [
                'id' => $bloodRequest->id,
                'blood_group' => $bloodRequest->blood_group,
                'units' => $bloodRequest->units,
                'city' => $bloodRequest->city,
                'status' => $bloodRequest->status,
                'donors_notified' => $donors->count(),
                'created_at' => $bloodRequest->created_at,
            ]
        ]);
    }
}
