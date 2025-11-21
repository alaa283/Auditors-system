<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    public function get_categories($id_lead_auditor = null)
    {
        $categories  = DB::table('categories')
        ->where('id_lead_auditor' ,  '=' , $id_lead_auditor)
        ->get();

        return response()->json([
            'status' => 1,
            'categories' => $categories
        ]);
    }
}
