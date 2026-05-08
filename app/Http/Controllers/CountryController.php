<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    // SHOW COUNTRY FORM
    public function index()
    {
        return view('country');
    }

    // SAVE COUNTRY
    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required',
            'country_code' => 'required'
        ]);

        Country::create([
            'country_name' => $request->country_name,
            'country_code' => $request->country_code
        ]);

        return back()->with('success', 'Country saved');
    }

    // SHOW ALL DATA
    public function showData()
    {
        $data = Country::all();

        return view('showdata', compact('data'));
    }

    // MANAGE CITIES
    public function manageCities($id)
    {
        $country = Country::findOrFail($id);

        $cities = City::where('country_id', $id)
                    ->with('country')
                    ->get();

        return view('city', compact('country', 'cities'));
    }

    // EDIT COUNTRY
    public function edit($id)
    {
        $editData = Country::findOrFail($id);

        return view('country', compact('editData'));
    }

    // UPDATE COUNTRY
    public function update(Request $request, $id)
    {
        $request->validate([
            'country_name' => 'required',
            'country_code' => 'required'
        ]);

        $country = Country::findOrFail($id);

        $country->update([
            'country_name' => $request->country_name,
            'country_code' => $request->country_code
        ]);

        return back()->with('success', 'Country updated successfully!');
    }

    // DELETE COUNTRY
    public function destroy($id)
    {
        Country::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Deleted successfully');
    }
}