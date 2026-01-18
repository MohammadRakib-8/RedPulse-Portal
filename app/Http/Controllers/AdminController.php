<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\RequestResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalDonors = Donor::count();
        $totalRequests = BloodRequest::count();
        $pendingRequests = BloodRequest::where('status', 'pending')->count();
        
        // Get recent requests with responses
        $recentRequests = BloodRequest::with(['hospital', 'hospital.user', 'response'])->latest()->take(5)->get();
        
        // Get recent donors
        $recentDonors = Donor::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalDonors', 'totalRequests', 'pendingRequests', 'recentRequests', 'recentDonors'));
    }

    public function requests()
    {
        $requests = BloodRequest::with(['hospital', 'hospital.user', 'response'])->latest()->get();
        return view('admin.requests', compact('requests'));
    }

    public function donors()
    {
        $donors = Donor::with('user')->get();
        return view('admin.donors', compact('donors'));
    }

    public function requestDetail($id)
    {
        $request = BloodRequest::with(['hospital', 'hospital.user', 'response', 'donations'])->findOrFail($id);
        return view('admin.request-detail', compact('request'));
    }

    public function respondToRequest(Request $request, $id)
    {
        $validated = $request->validate([
            'response' => 'required|in:approved,rejected,pending',
            'admin_notes' => 'nullable|string',
            'available_units' => 'nullable|integer|min:1',
        ]);

        $bloodRequest = BloodRequest::findOrFail($id);

        // Delete existing response if any
        $bloodRequest->response()->delete();

        // Create new response
        RequestResponse::create([
            'blood_request_id' => $bloodRequest->id,
            'response' => $validated['response'],
            'admin_notes' => $validated['admin_notes'],
            'admin_id' => auth()->id(),
            'available_units' => $validated['available_units'],
            'response_date' => now(),
        ]);

        // Update request status
        if ($validated['response'] === 'approved') {
            $bloodRequest->update(['status' => 'confirmed']);
        } else if ($validated['response'] === 'rejected') {
            $bloodRequest->update(['status' => 'completed']);
        }

        return redirect()->route('admin.requests')->with('success', 'Response submitted successfully!');
    }
}

