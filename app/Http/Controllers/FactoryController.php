<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class FactoryController extends Controller
{
    public function get_factory($id_factory = null)
    {
        $factory  = DB::table('factories')
        ->where('id' , $id_factory)
        ->get();

        return response()->json([
            // 'status' => 2,
            'factory' => $factory
        ]);
    }
}
