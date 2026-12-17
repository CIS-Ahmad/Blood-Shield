<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodDonation;
use App\Models\BloodType;
class BloodStorageController extends Controller
{
    public function index()
    {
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
        'bloodTypes'
        ));
    }
}
