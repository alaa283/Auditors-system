<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\Client;

class ClientController extends Controller
{
    //

    public function index()
    {
        $country  = DB::table('countries')
        ->orderBy('name')
        ->get();
        
        return view('coordinator.add_client',['countries'=> $country]);
    }

    public function client_store(Request $request)
    {
        $country  = DB::table('countries')
        ->orderBy('name')
        ->get();

        $client = new Client;
        $client->name = request('name');
        $client->country = request('country');
        $client->city = request('city');
        
        $request->validate([
            'name' => 'required|unique:clients',
            'country' => 'required',
            'city' => 'required',
        ]);
        
        $client->save();
        
        return redirect()->route('client',['countries'=> $country])->with('success', 'Add Client successfully.');
        // return view('coordinator.add_client', ['countries'=> $country]);
    }
}
