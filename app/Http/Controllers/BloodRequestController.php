<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Models\BloodType;
use App\Models\BloodDonation;
use Illuminate\Support\Facades\DB;

class BloodRequestController extends Controller
{
    public function index()
    {
        $requests = BloodRequest::with(['bloodType', 'admin'])
        ->orderBy('Req_Date', 'desc')
        ->get();

        return view('blood-requests.index', compact('requests'));
    }

    public function create()
    {
        $bloodTypes = BloodType::all()->map(function ($bloodType) {

            $bloodType->available_units = BloodDonation::where('Status', 1)
                ->whereDate('Expired_Date', '>=', today())
                ->whereHas('person', function ($query) use ($bloodType) {
                    $query->where('TypeID', $bloodType->TypeID);
                })
                ->count();

            return $bloodType;
        });

        return view('blood-requests.create', compact('bloodTypes'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'blood_type' => 'required|exists:Blood_Type,TypeID',
            'amount' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {

                // 1. Select the required available blood units
                $donations = BloodDonation::where('Status', 1)
                    ->whereDate('Expired_Date', '>=', today())
                    ->whereHas('person', function ($query) use ($request) {
                        $query->where('TypeID', $request->blood_type);
                    })
                    ->orderBy('Counter_ID')
                    ->lockForUpdate()
                    ->take((int) $request->amount)
                    ->get();

                // 2. Check whether enough units are available
                if ($donations->count() < $request->amount) {
                    throw new \Exception(
                        'Insufficient blood units available for this request.'
                    );
                }

                // 3. Create the blood request
                BloodRequest::create([
                    'TypeID' => $request->blood_type,
                    'Amount' => $request->amount,
                    'Req_Date' => today(),
                    'Admin_ID' => session('admin_id'),
                ]);

                // 4. Mark the selected blood units as unavailable
                BloodDonation::whereIn('Counter_ID', $donations->pluck('Counter_ID'))
                    ->update(['Status' => 0]);
            });

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('blood-requests.index')
            ->with('success', 'Blood request created and blood storage updated successfully!');
    }

}
