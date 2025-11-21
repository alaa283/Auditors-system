<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Apsca;
use App\Models\WitnessAuditStatus;
use App\Models\LeadAndIdAuditor;
use App\Models\AuditProgramAndIdAuditor;

class AdminController extends Controller
{
    //

    public function index()
    {
        $users = User::all();

        $usersInByCluster  = DB::table('users')
        ->where('cluster' , Auth::user()->cluster)
        ->count();

        $NameCluster = DB::table('cluster')
        ->where('id', Auth::user()->cluster)
        ->pluck('name')
        ->first();
    

        // dd($NameCluster);

        return view('home', compact('users'), ['counts'=> $usersInByCluster,'name'=> $NameCluster]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();        
        // return view('welcomeslider');
        return redirect()->route('login');
    }

    public function index_add_auditor()
    {
        $cluster  = DB::table('cluster')
        ->orderBy('name')
        ->get();

        return view('coordinator.add_auditor',['clusters'=> $cluster]);
    }

    public function store_auditor(Request $request)
    {
        $cluster  = DB::table('cluster')
        ->orderBy('name')
        ->get();

        // Create Auditor user
        $auditor = new User;

        $auditor->name = request('name');

        $auditor->cluster = request('cluster');
        $auditor->country = request('country');
        $auditor->city = request('city');

        $auditor->email = request('email');
        $auditor->password = Hash::make(request('password'));
        
        $auditor->type = 'Auditor';

        $auditor->social_auditor = request('social_auditor');
        $auditor->active_auditor = request('active_auditor');
        $auditor->status_auditor = request('status_auditor');
        
        $request->validate([
            'name' => 'required',
            'cluster' => 'required',
            'country' => 'required',
            'city' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required',
            'social_auditor' => 'required',
            'active_auditor' => 'required',
            'status_auditor' => 'required',
        ]);

        // Start transaction to ensure atomicity
        DB::beginTransaction();
        try 
        {
            // Save the auditor
            $auditor->save();

            // Create Apsca
            $apsca = new Apsca;
            $apsca->id_auditor = $auditor->id;
            $apsca->status = request('status');
            $apsca->Registration_number = request('Registration_number');
            $apsca->Exam_status = request('Exam_status');

            $request->validate([
                'Registration_number' => 'unique:apscas',
            ]);
            $apsca->save();

            // Create WitnessAuditStatus
            $witnessAuditStatus = new WitnessAuditStatus;
            $witnessAuditStatus->id_auditor = $auditor->id;
            $witnessAuditStatus->most_recent_witnessed_audit_date = request('most_recent_witnessed_audit_date');
            $witnessAuditStatus->most_recent_witnessed_audit_result = request('most_recent_witnessed_audit_result');
            $witnessAuditStatus->need_follow_up = request('need_follow_up');
            $witnessAuditStatus->planned_witnessed_audit_date = request('planned_witnessed_audit_date');
            
            $witnessAuditStatus->save();

            // Array for lead auditors
            $leadAuditors = [
                ['id' => 1, 'name' => 'social_1'],
                ['id' => 2, 'name' => 'environmental_2'],
                ['id' => 3, 'name' => 'security_3'],
                ['id' => 4, 'name' => 'technical_4']
            ];

            // Save LeadAndIdAuditor using loop
            foreach ($leadAuditors as $lead) {
                $leadAuditor = new LeadAndIdAuditor;
                $leadAuditor->id_auditor = $auditor->id;
                $leadAuditor->id_lead_auditor = $lead['id'];
                $leadAuditor->lead_auditor = request($lead['name']);
                $leadAuditor->save();
            }
            
            // Array for audit programs
            $auditPrograms = [
                ['id' => 1, 'name' => 'ics_s'],
                ['id' => 2, 'name' => 'coc'],
                ['id' => 3, 'name' => 'bsci'],
                ['id' => 4, 'name' => 'smeta'],
                ['id' => 5, 'name' => 'slcp'],
                ['id' => 6, 'name' => 'psci'],
                ['id' => 7, 'name' => 'msas'],
                ['id' => 8, 'name' => 'wrap'],
                ['id' => 9, 'name' => 'rpa'],
                ['id' => 10, 'name' => 'cpa'],
                ['id' => 11, 'name' => 'ics_e'],
                ['id' => 12, 'name' => 'auchan'],
                ['id' => 13, 'name' => 'HiggFEMGeneralVerifier'],
                ['id' => 14, 'name' => 'HiggFEMChemicalspecialist'],
                ['id' => 15, 'name' => 'ETPAudit'],
                ['id' => 16, 'name' => 'Cr6Audit'],
                ['id' => 17, 'name' => 'EnergyAuditor'],
                ['id' => 18, 'name' => 'AmforiBEPIenv'],
                ['id' => 19, 'name' => 'amforiBEPIChemicalMgmt'],
                ['id' => 20, 'name' => 'ZDHC_CM'],
                ['id' => 21, 'name' => 'ZDHC_top_10_issues'],
                ['id' => 22, 'name' => 'HUGO_BOSS'],
                ['id' => 23, 'name' => 'scan'],
                ['id' => 24, 'name' => 'OtherSecurity'],
                ['id' => 25, 'name' => 'ApparelHomeTextileI01'],
                ['id' => 26, 'name' => 'TrimsAccessoriesApparelI02'],
                ['id' => 27, 'name' => 'FabricI03'],
                ['id' => 28, 'name' => 'LuggageCaseI04'],
                ['id' => 29, 'name' => 'BagI05'],
                ['id' => 30, 'name' => 'HardwareToolsI06'],
                ['id' => 31, 'name' => 'GeneralHardgoodsI07'],
                ['id' => 32, 'name' => 'ToysPlushI08'],
                ['id' => 33, 'name' => 'ToysEI09'],
                ['id' => 34, 'name' => 'ToysCosmeticsPaintDoughI10'],
                ['id' => 35, 'name' => 'ToysOthersI11'],
                ['id' => 36, 'name' => 'ElectricalElectronicProductsI12'],
                ['id' => 37, 'name' => 'CandleCandleAccessoriesI13'],
                ['id' => 38, 'name' => 'FootwearI14'],
                ['id' => 39, 'name' => 'FurnitureI15'],
                ['id' => 40, 'name' => 'HealthBeautyItemsI16'],
                ['id' => 41, 'name' => 'HomeDecorationHomeRenovationI17'],
                ['id' => 42, 'name' => 'KitchenwareI18'],
                ['id' => 43, 'name' => 'PackagingMaterialsI19'],
                ['id' => 44, 'name' => 'PetSuppliesItemsI20'],
                ['id' => 45, 'name' => 'SportingGoodsI21'],
                ['id' => 46, 'name' => 'StationeryArtMaterialsI22'],
                ['id' => 47, 'name' => 'FoodI23'],
                ['id' => 48, 'name' => 'LeatherI24'],
                ['id' => 49, 'name' => 'ChemicalI25'],
                ['id' => 50, 'name' => 'Others'],
                ['id' => 51, 'name' => 'claimed'],
                ['id' => 52, 'name' => 'approved'],
                ['id' => 53, 'name' => 'approved'],
                ['id' => 54, 'name' => 'EurofinsCustomerAuditProgram'],
                ['id' => 55, 'name' => 'EurofinsCustomerAuditProgramName'],
            ];

            // Save AuditProgramAndIdAuditor using loop
            foreach ($auditPrograms as $program) {
                $auditProgram = new AuditProgramAndIdAuditor;
                $auditProgram->id_auditor = $auditor->id;
                $auditProgram->id_audit_program = $program['id'];
                $auditProgram->lead_auditor = request($program['name']) == 'on' ? 'yes' : 'no';
                $auditProgram->save();
            }
            // Commit transaction
            DB::commit();
        } 
        catch (\Exception $e) 
        {
            // Rollback in case of error
            DB::rollback();
            throw $e;
        }
        return redirect()->route('auditor',['clusters'=> $cluster])->with('success', 'Add Auditor successfully.');

        // return view('coordinator.add_auditor',['clusters'=> $cluster]);
    }

    public function All_Auditors()
    {
        $Select_All_Auditors  = DB::table('users')
        ->where('type','Auditor')
        ->select('id','name','email','social_auditor','active_auditor','status_auditor')
        ->get(); 
        
        return view('auditor.all_auditors' , ['All_Auditors' => $Select_All_Auditors]);
    }

    public function GetUpdateAuditor($id)
    {
        $SelectAuditor  = DB::table('users')
        ->where('users.id',$id)
        ->join('apscas', 'apscas.id_auditor','=','users.id')
        ->leftJoin('witness_audit_statuses', 'witness_audit_statuses.id_auditor','=','users.id')

        ->leftJoin('lead_and_id_auditors', 'lead_and_id_auditors.id_auditor','=','users.id')
        ->leftJoin('lead_auditors', 'lead_and_id_auditors.id_lead_auditor','=','lead_auditors.id')

        ->leftJoin('audit_programs', 'lead_auditors.id','=','audit_programs.lead_scope')
        ->leftJoin('audit_program_and_id_auditors as apa1', 'apa1.id_auditor','=','users.id')
        ->leftJoin('audit_program_and_id_auditors as apa2', 'apa2.id_audit_program','=','audit_programs.id')

        ->select(
            'users.id as id','users.name as name','users.email as email',
            'users.social_auditor as SocialAuditor',
            'users.active_auditor as ActiveAuditor',
            'users.status_auditor as StatusAuditor',
            'apscas.Registration_number as RegistrationNumber',
            'apscas.Exam_status as ExamStatus',
            'apscas.status as Status',
            'witness_audit_statuses.most_recent_witnessed_audit_date as MostDate',
            'witness_audit_statuses.most_recent_witnessed_audit_result as MostResult',
            'witness_audit_statuses.need_follow_up as FollowUp',
            'witness_audit_statuses.planned_witnessed_audit_date as PlannedDate',

            DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 1 THEN lead_and_id_auditors.lead_auditor END) as Social"),
            DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 2 THEN lead_and_id_auditors.lead_auditor END) as Environmental"),
            DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 3 THEN lead_and_id_auditors.lead_auditor END) as Security"),
            DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 4 THEN lead_and_id_auditors.lead_auditor END) as Technical"),

            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 1 THEN apa1.lead_auditor END) as ICS_Social"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 2 THEN apa1.lead_auditor END) as CoC"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 3 THEN apa1.lead_auditor END) as BSCI"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 4 THEN apa1.lead_auditor END) as SMETA"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 5 THEN apa1.lead_auditor END) as SLCP"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 6 THEN apa1.lead_auditor END) as PSCI"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 7 THEN apa1.lead_auditor END) as MSA_S"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 8 THEN apa1.lead_auditor END) as WRAP"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 9 THEN apa1.lead_auditor END) as RBA"),

            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 10 THEN apa1.lead_auditor END) as CPA"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 11 THEN apa1.lead_auditor END) as ICS_Environmental"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 12 THEN apa1.lead_auditor END) as Auchan"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 13 THEN apa1.lead_auditor END) as Higg_FEM_General_Verifier"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 14 THEN apa1.lead_auditor END) as Higg_FEM_Chemical_specialist"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 15 THEN apa1.lead_auditor END) as ETP_Audit"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 16 THEN apa1.lead_auditor END) as Cr6_Audit"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 17 THEN apa1.lead_auditor END) as Energy_auditor"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 18 THEN apa1.lead_auditor END) as amfori_BEPI_env"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 19 THEN apa1.lead_auditor END) as amfori_BEPI_Chemical_Mgmt"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 20 THEN apa1.lead_auditor END) as ZDHC_CM"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 21 THEN apa1.lead_auditor END) as ZDHC_top_10_issues"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 22 THEN apa1.lead_auditor END) as HUGO_BOSS"),

            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 23 THEN apa1.lead_auditor END) as SCAN"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 24 THEN apa1.lead_auditor END) as Other_Security"),

            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 25 THEN apa1.lead_auditor END) as Apparel_Home"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 26 THEN apa1.lead_auditor END) as Trims_Accessories"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 27 THEN apa1.lead_auditor END) as Fabric"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 28 THEN apa1.lead_auditor END) as Luggage_Case"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 29 THEN apa1.lead_auditor END) as Bag"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 30 THEN apa1.lead_auditor END) as Hardware_Tools"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 31 THEN apa1.lead_auditor END) as General_Hardgoods"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 32 THEN apa1.lead_auditor END) as Toys_Plush"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 33 THEN apa1.lead_auditor END) as Toys_E"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 34 THEN apa1.lead_auditor END) as Toys_Cosmetics"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 35 THEN apa1.lead_auditor END) as Toys_Others"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 36 THEN apa1.lead_auditor END) as Electrical_Electronic"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 37 THEN apa1.lead_auditor END) as CandleCandleAccessories"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 38 THEN apa1.lead_auditor END) as Footwear"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 39 THEN apa1.lead_auditor END) as Furniture"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 40 THEN apa1.lead_auditor END) as HealthandBeautyItems"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 41 THEN apa1.lead_auditor END) as HomeDecoration"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 42 THEN apa1.lead_auditor END) as Kitchenware"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 43 THEN apa1.lead_auditor END) as PackagingMaterials"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 44 THEN apa1.lead_auditor END) as PetSuppliesItems"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 45 THEN apa1.lead_auditor END) as SportingGoods"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 46 THEN apa1.lead_auditor END) as StationeryAndArtMaterials"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 47 THEN apa1.lead_auditor END) as Food"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 48 THEN apa1.lead_auditor END) as Leather"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 49 THEN apa1.lead_auditor END) as Chemical"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 50 THEN apa1.lead_auditor END) as Others"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 51 THEN apa1.lead_auditor END) as Claimed"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 52 THEN apa1.lead_auditor END) as Approved"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 53 THEN apa1.lead_auditor END) as MSA_T"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 54 THEN apa1.lead_auditor END) as EurofinsCustomerAuditProgram"),
            DB::raw("MAX(CASE WHEN apa1.id_audit_program = 55 THEN apa1.lead_auditor END) as EurofinsCustomerAuditProgramName")

        )
        ->groupBy(
            'users.id','users.name','users.email',
            'users.social_auditor','users.active_auditor','users.status_auditor',
            'apscas.Registration_number','apscas.Exam_status','apscas.status',
            'witness_audit_statuses.most_recent_witnessed_audit_date',
            'witness_audit_statuses.most_recent_witnessed_audit_result',
            'witness_audit_statuses.need_follow_up',
            'witness_audit_statuses.planned_witnessed_audit_date'
        )
        ->get();
        
        // dd($SelectAuditor);


        return view('auditor.update_auditor',['SelectData'=>$SelectAuditor]);
    }

    public function PostUpdateAuditor(Request $request, $id)
    {
        $SelectAuditor  = DB::table('users')
            ->where('users.id',$id)
            ->join('apscas', 'apscas.id_auditor','=','users.id')
            ->join('witness_audit_statuses', 'witness_audit_statuses.id_auditor','=','users.id')

            ->join('lead_and_id_auditors', 'lead_and_id_auditors.id_auditor','=','users.id')
            ->join('lead_auditors', 'lead_and_id_auditors.id_lead_auditor','=','lead_auditors.id')

            ->join('audit_programs', 'lead_auditors.id','=','audit_programs.lead_scope')
            ->join('audit_program_and_id_auditors as apa1', 'apa1.id_auditor','=','users.id')
            ->join('audit_program_and_id_auditors as apa2', 'apa2.id_audit_program','=','audit_programs.id')

            ->select(
                'users.id as id','users.name as name','users.email as email',
                'users.social_auditor as SocialAuditor',
                'users.active_auditor as ActiveAuditor',
                'users.status_auditor as StatusAuditor',
                'apscas.Registration_number as RegistrationNumber',
                'apscas.Exam_status as ExamStatus',
                'apscas.status as Status',
                'witness_audit_statuses.most_recent_witnessed_audit_date as MostDate',
                'witness_audit_statuses.most_recent_witnessed_audit_result as MostResult',
                'witness_audit_statuses.need_follow_up as FollowUp',
                'witness_audit_statuses.planned_witnessed_audit_date as PlannedDate',

                DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 1 THEN lead_and_id_auditors.lead_auditor END) as Social"),
                DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 2 THEN lead_and_id_auditors.lead_auditor END) as Environmental"),
                DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 3 THEN lead_and_id_auditors.lead_auditor END) as Security"),
                DB::raw("MAX(CASE WHEN lead_and_id_auditors.id_lead_auditor = 4 THEN lead_and_id_auditors.lead_auditor END) as Technical"),

                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 1 THEN apa1.lead_auditor END) as ICS_Social"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 2 THEN apa1.lead_auditor END) as CoC"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 3 THEN apa1.lead_auditor END) as BSCI"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 4 THEN apa1.lead_auditor END) as SMETA"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 5 THEN apa1.lead_auditor END) as SLCP"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 6 THEN apa1.lead_auditor END) as PSCI"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 7 THEN apa1.lead_auditor END) as MSA_S"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 8 THEN apa1.lead_auditor END) as WRAP"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 9 THEN apa1.lead_auditor END) as RBA"),

                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 10 THEN apa1.lead_auditor END) as CPA"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 11 THEN apa1.lead_auditor END) as ICS_Environmental"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 12 THEN apa1.lead_auditor END) as Auchan"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 13 THEN apa1.lead_auditor END) as Higg_FEM_General_Verifier"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 14 THEN apa1.lead_auditor END) as Higg_FEM_Chemical_specialist"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 15 THEN apa1.lead_auditor END) as ETP_Audit"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 16 THEN apa1.lead_auditor END) as Cr6_Audit"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 17 THEN apa1.lead_auditor END) as Energy_auditor"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 18 THEN apa1.lead_auditor END) as amfori_BEPI_env"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 19 THEN apa1.lead_auditor END) as amfori_BEPI_Chemical_Mgmt"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 20 THEN apa1.lead_auditor END) as ZDHC_CM"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 21 THEN apa1.lead_auditor END) as ZDHC_top_10_issues"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 22 THEN apa1.lead_auditor END) as HUGO_BOSS"),

                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 23 THEN apa1.lead_auditor END) as SCAN"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 24 THEN apa1.lead_auditor END) as Other_Security"),

                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 25 THEN apa1.lead_auditor END) as Apparel_Home"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 26 THEN apa1.lead_auditor END) as Trims_Accessories"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 27 THEN apa1.lead_auditor END) as Fabric"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 28 THEN apa1.lead_auditor END) as Luggage_Case"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 29 THEN apa1.lead_auditor END) as Bag"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 30 THEN apa1.lead_auditor END) as Hardware_Tools"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 31 THEN apa1.lead_auditor END) as General_Hardgoods"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 32 THEN apa1.lead_auditor END) as Toys_Plush"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 33 THEN apa1.lead_auditor END) as Toys_E"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 34 THEN apa1.lead_auditor END) as Toys_Cosmetics"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 35 THEN apa1.lead_auditor END) as Toys_Others"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 36 THEN apa1.lead_auditor END) as Electrical_Electronic"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 37 THEN apa1.lead_auditor END) as CandleCandleAccessories"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 38 THEN apa1.lead_auditor END) as Footwear"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 39 THEN apa1.lead_auditor END) as Furniture"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 40 THEN apa1.lead_auditor END) as HealthandBeautyItems"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 41 THEN apa1.lead_auditor END) as HomeDecoration"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 42 THEN apa1.lead_auditor END) as Kitchenware"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 43 THEN apa1.lead_auditor END) as PackagingMaterials"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 44 THEN apa1.lead_auditor END) as PetSuppliesItems"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 45 THEN apa1.lead_auditor END) as SportingGoods"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 46 THEN apa1.lead_auditor END) as StationeryAndArtMaterials"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 47 THEN apa1.lead_auditor END) as Food"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 48 THEN apa1.lead_auditor END) as Leather"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 49 THEN apa1.lead_auditor END) as Chemical"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 50 THEN apa1.lead_auditor END) as Others"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 51 THEN apa1.lead_auditor END) as Claimed"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 52 THEN apa1.lead_auditor END) as Approved"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 53 THEN apa1.lead_auditor END) as MSA_T"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 54 THEN apa1.lead_auditor END) as EurofinsCustomerAuditProgram"),
                DB::raw("MAX(CASE WHEN apa1.id_audit_program = 55 THEN apa1.lead_auditor END) as EurofinsCustomerAuditProgramName"),

            )
            ->groupBy(
                'users.id','users.name','users.email',
                'users.social_auditor','users.active_auditor','users.status_auditor',
                'apscas.Registration_number','apscas.Exam_status','apscas.status',
                'witness_audit_statuses.most_recent_witnessed_audit_date',
                'witness_audit_statuses.most_recent_witnessed_audit_result',
                'witness_audit_statuses.need_follow_up',
                'witness_audit_statuses.planned_witnessed_audit_date'
            )
        ->get();

        $cluster  = DB::table('cluster')
            ->orderBy('name')
        ->get();

        DB::beginTransaction();
        try {
            // Update main user
            $auditor = User::findOrFail($id);
            $auditor->name = $request->name;
            $auditor->email = $request->email;
            $auditor->social_auditor = $request->social_auditor;
            $auditor->active_auditor = $request->active_auditor;
            $auditor->status_auditor = $request->status_auditor;

            $auditor->save();
            // dd($auditor);

            // Update Apsca
            $apsca = Apsca::where('id_auditor', $id)->first();
            if($apsca)
            {
                $apsca->status = $request->status;
                $apsca->Registration_number = $request->Registration_number;
                $apsca->Exam_status = $request->Exam_status;
                $apsca->save();
            }

            // Update Witness Audit Status
            $witnessAuditStatus = WitnessAuditStatus::where('id_auditor', $id)->first();
            if($witnessAuditStatus)
            {
                $witnessAuditStatus->most_recent_witnessed_audit_date = $request->most_recent_witnessed_audit_date;
                $witnessAuditStatus->most_recent_witnessed_audit_result = $request->most_recent_witnessed_audit_result;
                $witnessAuditStatus->need_follow_up = $request->need_follow_up;
                $witnessAuditStatus->planned_witnessed_audit_date = $request->planned_witnessed_audit_date;
                $witnessAuditStatus->save();
            }

            // Array for lead auditors
            $leadAuditors = [
                ['id' => 1, 'name' => 'social_1'],
                ['id' => 2, 'name' => 'environmental_2'],
                ['id' => 3, 'name' => 'security_3'],
                ['id' => 4, 'name' => 'technical_4']
            ];

            // Save LeadAndIdAuditor using loop
            foreach ($leadAuditors as $lead) {
                $leadAuditor = LeadAndIdAuditor::where('id_auditor', $id)
                                ->where('id_lead_auditor', $lead['id'])->first();
                $leadAuditor->lead_auditor = request($lead['name']);
                $leadAuditor->save();
            }

            // Array for audit programs
            $auditPrograms = [
                ['id' => 1, 'name' => 'ics_s'],
                ['id' => 2, 'name' => 'coc'],
                ['id' => 3, 'name' => 'bsci'],
                ['id' => 4, 'name' => 'smeta'],
                ['id' => 5, 'name' => 'slcp'],
                ['id' => 6, 'name' => 'psci'],
                ['id' => 7, 'name' => 'msas'],
                ['id' => 8, 'name' => 'wrap'],
                ['id' => 9, 'name' => 'rpa'],
                ['id' => 10, 'name' => 'cpa'],
                ['id' => 11, 'name' => 'ics_e'],
                ['id' => 12, 'name' => 'auchan'],
                ['id' => 13, 'name' => 'HiggFEMGeneralVerifier'],
                ['id' => 14, 'name' => 'HiggFEMChemicalspecialist'],
                ['id' => 15, 'name' => 'ETPAudit'],
                ['id' => 16, 'name' => 'Cr6Audit'],
                ['id' => 17, 'name' => 'EnergyAuditor'],
                ['id' => 18, 'name' => 'AmforiBEPIenv'],
                ['id' => 19, 'name' => 'amforiBEPIChemicalMgmt'],
                ['id' => 20, 'name' => 'ZDHC_CM'],
                ['id' => 21, 'name' => 'ZDHC_top_10_issues'],
                ['id' => 22, 'name' => 'HUGO_BOSS'],
                ['id' => 23, 'name' => 'scan'],
                ['id' => 24, 'name' => 'OtherSecurity'],
                ['id' => 25, 'name' => 'ApparelHomeTextileI01'],
                ['id' => 26, 'name' => 'TrimsAccessoriesApparelI02'],
                ['id' => 27, 'name' => 'FabricI03'],
                ['id' => 28, 'name' => 'LuggageCaseI04'],
                ['id' => 29, 'name' => 'BagI05'],
                ['id' => 30, 'name' => 'HardwareToolsI06'],
                ['id' => 31, 'name' => 'GeneralHardgoodsI07'],
                ['id' => 32, 'name' => 'ToysPlushI08'],
                ['id' => 33, 'name' => 'ToysEI09'],
                ['id' => 34, 'name' => 'ToysCosmeticsPaintDoughI10'],
                ['id' => 35, 'name' => 'ToysOthersI11'],
                ['id' => 36, 'name' => 'ElectricalElectronicProductsI12'],
                ['id' => 37, 'name' => 'CandleCandleAccessoriesI13'],
                ['id' => 38, 'name' => 'FootwearI14'],
                ['id' => 39, 'name' => 'FurnitureI15'],
                ['id' => 40, 'name' => 'HealthBeautyItemsI16'],
                ['id' => 41, 'name' => 'HomeDecorationHomeRenovationI17'],
                ['id' => 42, 'name' => 'KitchenwareI18'],
                ['id' => 43, 'name' => 'PackagingMaterialsI19'],
                ['id' => 44, 'name' => 'PetSuppliesItemsI20'],
                ['id' => 45, 'name' => 'SportingGoodsI21'],
                ['id' => 46, 'name' => 'StationeryArtMaterialsI22'],
                ['id' => 47, 'name' => 'FoodI23'],
                ['id' => 48, 'name' => 'LeatherI24'],
                ['id' => 49, 'name' => 'ChemicalI25'],
                ['id' => 50, 'name' => 'Others'],
                ['id' => 51, 'name' => 'claimed'],
                ['id' => 52, 'name' => 'approved'],
                ['id' => 53, 'name' => 'approved'],
                ['id' => 54, 'name' => 'EurofinsCustomerAuditProgram'],
                ['id' => 55, 'name' => 'EurofinsCustomerAuditProgramName'],
            ];

            // Save AuditProgramAndIdAuditor using loop
            foreach ($auditPrograms as $program) {
                $auditProgram = AuditProgramAndIdAuditor::where('id_auditor', $id)
                                ->where('id_audit_program', $program['id'])->first();
                $auditProgram->lead_auditor = request($program['name']) == 'on' ? 'yes' : 'no';
                $auditProgram->save();
            }

            DB::commit();
            return redirect()->route('UpdateAuditor',['id'=>$id,'clusters'=> $cluster,'SelectData'=>$SelectAuditor])->with('success', 'Add Finding successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
        // return redirect()->route('UpdateAuditor',['id'=>$id,'clusters'=> $cluster,'SelectData'=>$SelectAuditor])->with('success', 'Add Finding successfully.');
        // return view('auditor.update_auditor',['clusters'=> $cluster,'SelectData'=>$SelectAuditor]);
    }
}
