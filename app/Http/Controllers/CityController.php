<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class CityController extends Controller
{
    public function get_cities($id_country = null)
    {
        $cities  = DB::table('cities')
        ->where('country_id' , $id_country)
        ->get();

        return response()->json([
            'status' => 1,
            'cities' => $cities
        ]);
    }
}
