<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Person;
use App\Models\BloodType;
class DonorController extends Controller
{


    public function index()
    {
        $donors = Person::with('bloodType')->get();

        return view('donors.index', compact('donors'));
    }

    public function show($id)
    {
        $donor = Person::with('bloodType')->findOrFail($id);

        return view('donors.show', compact('donor'));
    }

    public function create()
    {
        $bloodTypes = BloodType::all();

        return view('donors.create', compact('bloodTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => 'required|email|unique:Person,Email',
            'blood_type' => ['required', 'exists:Blood_Type,TypeID'],
        ]);

        Person::create([
            'Full_Name' => $validated['name'],
            'Phone' => $validated['phone'],
            'Email' => $validated['email'],
            'TypeID' => $validated['blood_type'],
        ]);

        return redirect()
            ->route('donors.index')
            ->with('success', 'Donor added successfully!');
    }

    public function checkEmail(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
            ]);

            $exists = Person::where('Email', $request->email)->exists();

            return response()->json([
                'available' => !$exists,
            ]);
        }

}
