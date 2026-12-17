<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Person;

class DonationController extends Controller
{
    
    public function index()
    {
        return view('donations.index');
    }

    public function search(Request $request)
    {
        $id = $request->input('donor_id');

        $donor = Person::with('bloodType')->find($id);

        if (!$donor) {
            return redirect()->route('donations.index')
                ->with('error', 'Donor not found. Please check the ID.');
        }

        return view('donations.index', compact('donor'));
    }
   

    
}