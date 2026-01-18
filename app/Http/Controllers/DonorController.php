<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;

class DonorController extends Controller
{
    public function dashboard()
    {
        $donor = Donor::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'blood_group' => 'Not Specified',
                'city' => 'Not Specified',
                'phone' => 'Not Specified',
                'verified' => false,
            ]
        );

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $donor->id,
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'blood_group' => $donor->blood_group,
                'city' => $donor->city,
                'phone' => $donor->phone,
                'verified' => $donor->verified,
            ]
        ]);
    }

    public function profile()
    {
        $donor = Donor::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'blood_group' => 'Not Specified',
                'city' => 'Not Specified',
                'phone' => 'Not Specified',
                'verified' => false,
            ]
        );

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $donor->id,
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'blood_group' => $donor->blood_group,
                'city' => $donor->city,
                'phone' => $donor->phone,
                'verified' => $donor->verified,
            ]
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'blood_group' => 'required',
            'city' => 'required',
            'phone' => 'required',
        ]);

        $donor = Donor::updateOrCreate(
            ['user_id' => auth()->id()],
            $request->only('blood_group', 'city', 'phone')
        );

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => [
                'id' => $donor->id,
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'blood_group' => $donor->blood_group,
                'city' => $donor->city,
                'phone' => $donor->phone,
                'verified' => $donor->verified,
            ]
        ]);
    }
}
