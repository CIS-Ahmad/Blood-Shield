<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodDonation;
use App\Models\BloodType;
use App\Models\Person;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;

class BloodStorageController extends Controller
{
    public function index()
    {
        $donor = null;

        if (session()->has('donor_id') || old('donor_id')) {
            $donorId = old('donor_id') ?? session('donor_id');

            $donor = Person::with('bloodType')->find($donorId);
        }

        $totalAvailableUnits = BloodDonation::where('Status', 1)
        ->whereDate('Expired_Date', '>=', now())
        ->count();

        $totalBloodTypes = BloodType::count();

        $bloodTypes = BloodType::all()->map(function ($bloodType) {

        $bloodType->available_units = BloodDonation::where('Status', 1)
            ->whereDate('Expired_Date', '>=', today())
            ->whereHas('person', function ($query) use ($bloodType) {
                $query->where('TypeID', $bloodType->TypeID);
            })->count();
            return $bloodType;
        });

        return view('storage', compact(
            'totalAvailableUnits',
            'totalBloodTypes',
            'bloodTypes',
            'donor'
        ));
    }

    public function searchDonor(Request $request)
    {
        $request->validate([
            'donor_id' => 'required|integer|min:1',
        ]);

        $donor = Person::with('bloodType')
            ->find($request->donor_id);

            if (!$donor) {
            return redirect()->route('storage')
                ->with('error', 'Donor not found. Please check the ID.');
            
        }

        return redirect()->route('storage')
        ->with('donor_id', $donor->ID);
    
    }


    public function storeDonation(Request $request)
    {
            $request->validate([
            'donor_id' => 'required|integer|exists:Person,ID',
            'quantity' => 'required|integer|min:1|max:3',
        ], [
            'quantity.min' => 'Minimum donation quantity is 1 unit.',
            'quantity.max' => 'Maximum donation quantity is 3 units.',
        ]);

        $admin = Admin::where('Username', session('username'))->first();

        if (!$admin) {
            return redirect()->route('storage')
                ->with('error', 'Unable to identify the logged-in admin.');
        }

        $donationDate = now()->toDateString();
        $expiredDate = now()->addDays(14)->toDateString();

        DB::transaction(function () use ($request, $admin, $donationDate, $expiredDate) {

            for ($i = 0; $i < $request->quantity; $i++) {

                BloodDonation::create([
                    'ID' => $request->donor_id,
                    'Admin_ID' => $admin->Admin_ID,
                    'Donate_Date' => $donationDate,
                    'Status' => 1,
                    'Expired_Date' => $expiredDate,
                ]);

            }

        });

        return redirect()->route('storage')
            ->with('success', 'Donation recorded successfully!');
    }

}
