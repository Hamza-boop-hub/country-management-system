<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class CityController extends Controller
{
    // SHOW CITY PAGE
    public function index()
    {
        $cities = City::with('country')->get();

        return view('city', compact('cities'));
    }

    // SAVE CITY
    public function storeCity(Request $request)
    {
        $request->validate([
            'city_name' => 'required',
            'country_id' => 'required'
        ]);

        City::create([
            'city_name' => $request->city_name,
            'country_id' => $request->country_id
        ]);

        return redirect()->back()->with('success', 'City saved successfully!');
    }

    // DELETE CITY
    public function destroy($id)
    {
        City::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'City deleted successfully!');
    }
}