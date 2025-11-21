<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Models\Factory;

use App\Models\FindingAdded;

use App\Imports\ImportFactory;

use Maatwebsite\Excel\Facades\Excel;

class CoordinatorController extends Controller
{
    //

    public function index()
    {
        $country  = DB::table('countries')
        ->orderBy('name')
        ->get();

        $industry  = DB::table('industries')
        ->get();

        return view('coordinator.add_factory',['countries'=> $country , 'industries'=> $industry]);
    }

    public function index2()
    {
        $factories  = DB::table('factories')
        ->get();

        $lead_auditor  = DB::table('lead_auditors')
        ->get();

        $clients  = DB::table('clients')
        ->get();

        // dd($audit_scope);

        return view('coordinator.add_new_audit', ['factories'=> $factories,  'clients'=> $clients, 'audit_scopes'=> $lead_auditor]);
    }

    public function get_audit_scope($id_lead_auditor = null , $id_auditor = null)
    {
        $audit_scope  = DB::table('audit_programs')
        ->join('audit_program_and_id_auditors', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
        ->where('audit_programs.lead_scope' ,  '=' , $id_lead_auditor)
        ->where('audit_program_and_id_auditors.id_auditor' ,  '=' , $id_auditor)
        ->where('audit_program_and_id_auditors.lead_auditor' , '=' , 'yes')
        // ->select('audit_program.name', 'audit_program_and_id_auditors.id_auditor')

        ->get();


        return response()->json([
            // 'status' => 2,
            'audit_scope' => $audit_scope
        ]);
    }

    public function get_auditor($id_country2 = null)
    {
        $auditor  = DB::table('users')
        ->where('country' , $id_country2)
        ->where('type' , '=' , 'Auditor')
        ->get();

        return response()->json([
            // 'status' => 2,
            'auditor' => $auditor
        ]);
    }

    public function factory_store( Request $request)
    {
        $country  = DB::table('countries')
        ->orderBy('name')
        ->get();

        $industry  = DB::table('industries')
        ->get();

        $factory = new Factory;
        $factory->name = request('name');
        $factory->country = request('country');
        $factory->id_city = request('id_city');
        $factory->number_workers = request('number_workers');
        $factory->industry = request('industry');

        $request->validate([
            'name' => 'required|unique:factories',
            'country' => 'required',
            'id_city' => 'required',
            'industry' => 'required',
            'number_workers' => 'required',
        ]);

        $factory->save();

        return redirect()->route('factory',['countries'=> $country , 'industries'=> $industry])->with('success', 'Add Factory successfully.');
        // return view('coordinator.add_factory', ['countries'=> $country , 'industries'=> $industry]);
    }

    public function finding_store( Request $request)
    {
        $factories  = DB::table('factories')
        ->get();

        $lead_auditor  = DB::table('lead_auditors')
        ->get();

        $clients  = DB::table('clients')
        ->get();

        $finding_added = new FindingAdded;
        $finding_added->code = request('code');
        $finding_added->id_factory = request('id_factory');
        $finding_added->start_date = request("start_date");
        $finding_added->end_date = request("end_date");
        $finding_added->id_auditor  = request('id_auditor');
        $finding_added->client = request('client');
        $finding_added->audit_scope = request('audit_scope');
        $finding_added->audit_protocol = request('audit_protocol');
        $finding_added->audit_type = request('audit_type');
        $finding_added->comment = request('comment');

        $request->validate([
            'code' => 'required|unique:finding_addeds|max:255',
            'id_factory' => 'required',
            'id_auditor' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            // 'code' => 'required|unique:finding_addeds|max:255',
            // 'code' => 'required|unique:finding_addeds|max:255',
            // 'code' => 'required|unique:finding_addeds|max:255',
        ]);
        
        $finding_added->save();

        return redirect()->route('AddNewAudit',['factories'=> $factories, 'clients'=> $clients, 'audit_scopes'=> $lead_auditor])->with('success', 'Add Finding successfully.');
        // return view('coordinator.add_new_audit', ['factories'=> $factories, 'clients'=> $clients, 'audit_scopes'=> $lead_auditor])->with('success', 'Add Audit successfully.');
    }



}
