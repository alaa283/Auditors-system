<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

class SubCategoryController extends Controller
{
    
    public function sub_categories($id_category = null)
    {
        $sub_categories  = DB::table('sub_categories')
        ->where('id_category' , $id_category)
        ->get();

        return response()->json([
            'status' => 1,
            'sub_categories' => $sub_categories
        ]);
    }
}
