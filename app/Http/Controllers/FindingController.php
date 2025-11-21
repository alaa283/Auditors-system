<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\FindingAdded;

use Illuminate\Support\Facades\Auth;


class FindingController extends Controller
{
    //

    public function index($id = null, $id_auditor=null)
    {
        $id_auditor = Auth::user()->id;
        $finding_added = FindingAdded::findorfail($id);
        $type_auditor = Auth::user()->type;

        // dd($type_auditor);

        if($type_auditor == 'ADMIN')
        {
            $finding_added = FindingAdded::where('id', $id)
            ->firstOrFail();
        }

        elseif ($type_auditor == 'Auditor') {
            $finding_added = FindingAdded::where('id', $id)
            ->where('id_auditor', $id_auditor)
            ->firstOrFail();
        }


        $factories  = DB::table('factories')
        ->join('finding_addeds', 'finding_addeds.id_factory', '=', 'factories.id')
        ->join('industries', 'factories.industry', '=', 'industries.id')
        ->where('finding_addeds.id', $id)
        ->select('finding_addeds.*', 'factories.name as Name', 'factories.number_workers as Numbers', 'industries.name as NameIndustry', 'industries.id as IdIndustry')
        ->get();

        $audit_scope  = DB::table('lead_auditors')
        ->join('finding_addeds', 'finding_addeds.audit_scope', '=', 'lead_auditors.id')
        ->where('finding_addeds.id', $id)
        ->select('lead_auditors.name','lead_auditors.id')
        ->get();

        // dd($factories);

        $categories  = DB::table('categories')
        ->orderBy('name','ASC')
        ->get();

        $issues  = DB::table('issues')
        ->get();

        return view('add_finding', ['finding_added'=> $finding_added, 'factories'=> $factories ,'issues'=> $issues, 'categories'=> $categories, 'audit_scope'=> $audit_scope]);
    }

    public function find_categories($id_lead_auditor = null)
    {
        $categories  = DB::table('categories')
        ->where('id_lead_auditor' , $id_lead_auditor)
        ->get();

        return response()->json([
            // 'status' => 2,
            'categories' => $categories
        ]);
    }

    public function issues_find(Request $request)
    {
        $id_sub_category = empty($request->input('id_sub_category')) ? null : $request->input('id_sub_category');
        $id_category = empty($request->input('id_category')) ? null : $request->input('id_category');

        $issues  = DB::table('issues')
        ->where('id_sub_category' , $id_sub_category)
        ->Where('id_category', $id_category)
        ->get();

        return response()->json([
            // 'status' => 2,
            'issues' => $issues
        ]);
    }

    public function confirm_issues($id=null,$id_category=null,$id_sub_category=null)
    {
        $issues_findings  = DB::table('finding_addeds')
        ->where('id' , $id)
        ->where('id_sub_category' , $id_sub_category)
        ->where('id_category' , $id_category)
        ->get();

        $issues  = DB::table('issues')
        ->get();

        return response()->json([
            // 'status' => 2,
            'issues_findings' => $issues_findings,
            'issues' => $issues
        ]);
    }

    public function search_issues(Request $request, $id_sub_category = null)
    {
        $issues  = DB::table('issues')
        ->where('id_sub_category' , $id_sub_category)
        ->where(function ($query) use ($request) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('criticality', 'like', '%' . $request->search . '%');
        })

        // ->where('title','Like', '%'.$request->search.'%')
        // ->orWhere('criticality','Like', '%'.$request->search.'%')
        ->get();

        $output="";

        $business_critical = "Business Critical";
        $critical = "Critical";
        $major = "Major";
        $minor = "Minor";

       

        foreach ($issues as $issue)
        {

            $output.=
            '<tr><td><input class="form-check-input" style="margin-right: 1em;"
                type="checkbox"  value="'.$issue->id.'" id="title_'.$issue->id.'">'.$issue->title.'</td>'.
                '<td class="'.(($issue->criticality == $business_critical) ? 'black-business': 
                   (($issue->criticality == $critical) ? 'red-critical':
                   (($issue->criticality == $major) ? 'orange-major':
                   (($issue->criticality == $minor) ? 'yellow-minor':''))))
                .'">'.$issue->criticality.'</td> 
            </tr>';
        }

        return response($output);
    }

    /* public function categories()
        {
            $categories  = DB::table('categories')
            ->select('categories.id' , 'categories.name','sub_categories.id',
            'sub_categories.name','sub_categories.id_category')
            ->join('sub_categories' , 'categories.id', '=','sub_categories.id_category')
            ->where('categories.id' , $requested->id)
            ->get();

            return response()->json($categories);
        }
    */

    public function show_finding()
    {
        $id_auditor = Auth::user()->id;

        $All_audits  = DB::table('finding_addeds')
        ->where('id_auditor' , $id_auditor)
        ->join('users', 'finding_addeds.id_auditor', '=', 'users.id')
        ->select('users.name as name','finding_addeds.id as id','finding_addeds.code as code','finding_addeds.start_date as start_date','finding_addeds.end_date as end_date','finding_addeds.status as status','finding_addeds.audit_scope as audit_scope')
        ->get();

        // dd($All_audits);
        $audit_scopes  = DB::table('lead_auditors')
        ->get();

        $All_audits_admin  = DB::table('finding_addeds')
        ->join('users', 'finding_addeds.id_auditor', '=', 'users.id')
        ->select('users.name as name','finding_addeds.id as id','finding_addeds.code as code','finding_addeds.start_date as start_date','finding_addeds.end_date as end_date','finding_addeds.status as status','finding_addeds.audit_scope as audit_scope')
        ->get();
        return view('auditor.all_audit' , ['all_audits' => $All_audits , 'all_audits_admin' => $All_audits_admin, 'audit_scopes' => $audit_scopes]);
    }

    public function store($id)
    {  
        
        $finding_added = new FindingAdded;
        $finding_added = $finding_added->findorfail($id);
        // $finding_added->start_date = request("start_date");
        // $finding_added->end_date = request("end_date");
        $finding_added->rating = request("rating");
        $finding_added->number_of_Observation = request("number_of_Observation");
        $finding_added->id_category = request("id_category");
        $finding_added->id_sub_category = request("id_sub_category");
        $finding_added->issues  = json_encode(request("issues"));
        $finding_added->status  = request("status");
        // dd($finding_added);

        $finding_added->save();

        return redirect()->route('add_finding',['id'=>$id])->with('success', 'Add Finding successfully.');

    }
}


