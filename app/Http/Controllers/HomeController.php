<?php

namespace App\Http\Controllers;
use App\Models\Person;
use App\Models\BloodDonation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalDonors = Person::count();

        $totalDonations = BloodDonation::count();

        $availableUnits = BloodDonation::where('Status', 1)
            ->whereDate('Expired_Date', '>=', now())
            ->count();

        $todayDonations = BloodDonation::whereDate('Donate_Date', today())
            ->count();

        return view('home', compact(
            'totalDonors',
            'totalDonations',
            'availableUnits',
            'todayDonations'
        ));
    }
}
