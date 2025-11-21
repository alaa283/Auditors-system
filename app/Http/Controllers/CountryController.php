<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class CountryController extends Controller
{
    public function get_country($id_country = null)
    {
        $country  = DB::table('countries')
        ->where('id' , $id_country)
        ->get();

        return response()->json([
            // 'status' => 2,
            'country' => $country
        ]);
    }
    
    public function get_countries($id_cluster = null)
    {
        $clusters  = DB::table('countries')
        ->where('cluster_id' , $id_cluster)
        ->get();

        return response()->json([
            'status' => 1,
            'clusters' => $clusters
        ]);
    }
}
