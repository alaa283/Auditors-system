<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class CharController extends Controller
{
    //

    public function get_audit_scope_char($id = null)
    {
        $audit_scope  = DB::table('audit_programs')
        ->join('lead_auditors', 'lead_auditors.id', '=', 'audit_programs.lead_scope')
        ->where('audit_programs.lead_scope' ,  '=' , $id)
        ->select('audit_programs.id as a_id','audit_programs.name as a_name')
        ->get();

        $categories  = DB::table('categories')
        ->join('lead_auditors', 'lead_auditors.id', '=', 'categories.id_lead_auditor')
        ->where('categories.id_lead_auditor' ,  '=' , $id)
        ->select('categories.id as c_id','categories.name as c_name')
        ->get();


        return response()->json([
            // 'status' => 2,
            'audit_scope' => $audit_scope,
            'GetCategories' => $categories
        ]);
    }

    public function get_sub_categories($id = null)
    {
        $get_sub_categories = DB::table('sub_categories')
        ->join('categories', 'categories.id', '=', 'sub_categories.id_category')
        ->where('sub_categories.id_category' ,  '=' , $id)
        ->select('sub_categories.id as sc_id','sub_categories.name as sc_name')
        ->get();


        return response()->json([
            'GetSubCategories' => $get_sub_categories
        ]);
    }

    public function CharAuditor()
    {
        $audtiors  = DB::table('users')
        ->where('type' , '=' , 'Auditor')
        ->get();

        $cluster  = DB::table('cluster')
        ->orderBy('name')
        ->get();

        $lead_auditor  = DB::table('lead_auditors')
        ->get();
    
        return view('chars.char_auditor',['auditors' => $audtiors, 'clusters'=> $cluster, 'audit_scopes' => $lead_auditor]);
    }

    public function getCharAuditor($id_auditor = NULL, $start_date = NULL, $end_date = NULL, $cluster = NULL, $country = NULL, $city = NULL, $audit_scope = NULL, $audit_protocol = NULL, $categories = NULL, $sub_categories = NULL)
    {

        // If no dates provided, default to today
        if (is_null($start_date) || is_null($end_date)) 
        {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d');
        }

        // dd($month);

        $totalAuditsForAuditor  = DB::table('finding_addeds')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor' , $id_auditor)
        ->count('id_auditor');

        $AuditScope = DB::table('finding_addeds')
        ->join('lead_auditors', 'finding_addeds.audit_scope', '=', 'lead_auditors.id')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor' , $id_auditor)
        ->select('lead_auditors.name as name',DB::raw('COUNT(finding_addeds.audit_scope) as audit_count'))
        ->groupBy('finding_addeds.audit_scope', 'lead_auditors.name') // Ensure all selected columns are included
        ->orderBy('lead_auditors.name', 'asc')
        ->get();

        $total_categories = DB::table('finding_addeds')
        ->join('categories', 'finding_addeds.id_category', '=', 'categories.id')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor' , $id_auditor)
        ->select('categories.name as name',DB::raw('COUNT(finding_addeds.id_category) as category_count'))
        ->groupBy('finding_addeds.id_category', 'categories.name') // Ensure all selected columns are included
        ->orderBy('categories.name', 'asc')
        ->get();

        $total_sub_categories = DB::table('finding_addeds')
        ->join('sub_categories', 'finding_addeds.id_sub_category', '=', 'sub_categories.id')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor' , $id_auditor)
        ->select('sub_categories.name as name',DB::raw('COUNT(finding_addeds.id_sub_category) as sub_category_count'))
        ->groupBy('finding_addeds.id_sub_category', 'sub_categories.name') // Ensure all selected columns are included
        ->orderBy('sub_categories.name', 'asc')
        ->get();


        $totalCriticality  = DB::table('finding_addeds')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor' , $id_auditor)
        ->select('id_auditor', 'rating', DB::raw('COUNT(rating) as rating_count'))
        ->groupBy('id_auditor','rating')
        ->get();

        $issuesRecords = DB::table('finding_addeds')
        ->whereBetween('start_date', [$start_date, $end_date])
        ->where('id_auditor', $id_auditor)
        ->select('issues')
        ->get();
    
        $criticalityCounts = []; // Initialize outside the loop
    
        foreach ($issuesRecords as $record) {
            $issue_ids_array = json_decode($record->issues, true);
        
            if (is_array($issue_ids_array)) {
                foreach ($issue_ids_array as $issue_id) {
                    $issueDetails = DB::table('issues')
                        ->where('id', $issue_id)
                        ->select('criticality')
                        ->first();
        
                    // Check if the issue exists
                    if ($issueDetails) {
                        // Check if criticality is empty or null, if so, assign 'Observation'
                        $criticality = !empty($issueDetails->criticality) ? $issueDetails->criticality : 'Observation';
        
                        // Increment the count for the specific criticality type
                        if (isset($criticalityCounts[$criticality])) {
                            $criticalityCounts[$criticality]++;
                        } else {
                            $criticalityCounts[$criticality] = 1;
                        }
                    }
                }
            }
        }
    
        // Sort the criticalityCounts array by its keys (criticality) in ascending order
        ksort($criticalityCounts);    

        $cluster = ($cluster === 'null') ? NULL : $cluster;
        $country = ($country === 'null') ? NULL : $country;
        $city = ($city === 'null') ? NULL : $city;

        $audit_scope = ($audit_scope === 'null') ? NULL : $audit_scope;
        $audit_protocol = ($audit_protocol === 'null') ? NULL : $audit_protocol;

        $categories = ($categories === 'null') ? NULL : $categories;
        $sub_categories = ($sub_categories === 'null') ? NULL : $sub_categories;


        $totalAuditsForAuditors = DB::table('finding_addeds')
        ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
        ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
        ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id') // adjust this according to your table structure
        ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
        ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
        ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
        ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
        ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

        // Apply filters only if values are not NULL
        if ($city != NULL)
        {
            $totalAuditsForAuditors->where('cities.id', $city);
        }

        if ($country != NULL)
        {
            $totalAuditsForAuditors->where('c1.id', $country);
        }

        if ($cluster != NULL)
        {
            $totalAuditsForAuditors->where('cluster.id', $cluster);
        }

        if ($audit_scope != NULL)
        {
            $totalAuditsForAuditors->where('d1.id', $audit_scope);
        }

        if ($audit_protocol != NULL)
        {
            $totalAuditsForAuditors->where('d2.id', $audit_protocol);
        }
        if ($categories != NULL) {
            $totalAuditsForAuditors->where('cat.id', $categories);
        }

        if ($sub_categories != NULL) {
            $totalAuditsForAuditors->where('sc.id', $sub_categories);
        }

        // Apply the date range filter for all records if no filters are applied
        $totalAuditsForAuditors->whereBetween('finding_addeds.start_date', [$start_date, $end_date]);
        $totalAuditsForAuditorsCount = $totalAuditsForAuditors->count('finding_addeds.id');
                   
        $AuditScopes = DB::table('finding_addeds')
        ->join('lead_auditors', 'finding_addeds.audit_scope', '=', 'lead_auditors.id')
        ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
        ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
        ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id') // adjust this according to your table structure
        ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
        ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
        ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
        ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
        ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

        // Apply filters only if values are not NULL
        if ($city != NULL) {
        $AuditScopes->where('cities.id', $city);
        }

        if ($country != NULL) {
        $AuditScopes->where('c1.id', $country);
        }

        if ($cluster != NULL) {
        $AuditScopes->where('cluster.id', $cluster);
        }

        if ($audit_scope != NULL)
        {
            $AuditScopes->where('d1.id', $audit_scope);
        }

        if ($audit_protocol != NULL)
        {
            $AuditScopes->where('d2.id', $audit_protocol);
        }
        if ($categories != NULL) {
            $totalAuditsForAuditors->where('cat.id', $categories);
        }

        if ($sub_categories != NULL) {
            $totalAuditsForAuditors->where('sc.id', $sub_categories);
        }

        $AuditScopes->whereBetween('start_date', [$start_date, $end_date]);
        $AuditScopess = $AuditScopes-> select('lead_auditors.name',DB::raw('COUNT(finding_addeds.audit_scope) as audit_count'))
        ->groupBy('finding_addeds.audit_scope', 'lead_auditors.name') // Ensure all selected columns are included
        ->orderBy('lead_auditors.id', 'desc')
        ->get();

        $totalCriticalitys  = DB::table('finding_addeds')
        ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
        ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
        ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id') // adjust this according to your table structure
        ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
        ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
        ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
         ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
        ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

        // Apply filters only if values are not NULL
        if ($city != NULL) {
        $totalCriticalitys->where('cities.id', $city);
        }

        if ($country != NULL) {
        $totalCriticalitys->where('c1.id', $country);
        }

        if ($cluster != NULL) {
        $totalCriticalitys->where('cluster.id', $cluster);
        }
        if ($audit_scope != NULL)
        {
            $totalCriticalitys->where('d1.id', $audit_scope);
        }

        if ($audit_protocol != NULL)
        {
            $totalCriticalitys->where('d2.id', $audit_protocol);
        }
        if ($categories != NULL) {
            $totalAuditsForAuditors->where('cat.id', $categories);
        }

        if ($sub_categories != NULL) {
            $totalAuditsForAuditors->where('sc.id', $sub_categories);
        }

        $totalCriticalitys->whereBetween('finding_addeds.start_date', [$start_date, $end_date]);

        $totalCriticalityss = $totalCriticalitys->select('finding_addeds.rating as f_rating', DB::raw('COUNT(finding_addeds.rating) as rating_count'))
        ->groupBy('finding_addeds.rating')
        ->get();

        $issuesRecordss = DB::table('finding_addeds')
        ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
        ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
        ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id') // adjust this according to your table structure
        ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
        ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
        ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
        ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
        ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

        // Apply filters only if values are not NULL
            if ($city != NULL) {
            $issuesRecordss->where('cities.id', $city);
            }
    
            if ($country != NULL) {
            $issuesRecordss->where('c1.id', $country);
            }
    
            if ($cluster != NULL) {
            $issuesRecordss->where('cluster.id', $cluster);
            }
            if ($audit_scope != NULL)
            {
                $issuesRecordss->where('d1.id', $audit_scope);
            }
    
            if ($audit_protocol != NULL)
            {
                $issuesRecordss->where('d2.id', $audit_protocol);
            }
            if ($categories != NULL) {
                $totalAuditsForAuditors->where('cat.id', $categories);
            }

            if ($sub_categories != NULL) {
                $totalAuditsForAuditors->where('sc.id', $sub_categories);
            }

            $issuesRecordss = $issuesRecordss->whereBetween('finding_addeds.start_date', [$start_date, $end_date])
            ->select('issues')
            ->get();
    
        $criticalityCountss = []; // Initialize outside the loop
    
        foreach ($issuesRecordss as $record) {
            $issue_ids_arrays = json_decode($record->issues, true);
        
            if (is_array($issue_ids_arrays)) {
                foreach ($issue_ids_arrays as $issue_id) {
                    $issueDetails = DB::table('issues')
                        ->where('id', $issue_id)
                        ->select('criticality')
                        ->first();
        
                    // Check if the issue exists
                    if ($issueDetails) {
                        // Check if criticality is empty or null, if so, assign 'Observation'
                        $criticality = !empty($issueDetails->criticality) ? $issueDetails->criticality : 'Observation';
        
                        // Increment the count for the specific criticality type
                        if (isset($criticalityCountss[$criticality])) {
                            $criticalityCountss[$criticality]++;
                        } else {
                            $criticalityCountss[$criticality] = 1;
                        }
                    }
                }
            }
        }
    
        // Sort the criticalityCountss array by its keys (criticality) in ascending order
        ksort($criticalityCountss); 
    

    $CategoryScopes = DB::table('finding_addeds')
    ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
    ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
    ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id')
    ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
    ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
    ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
    ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
    ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

    // Apply same filters
    if ($city != NULL) {
        $CategoryScopes->where('cities.id', $city);
    }

    if ($country != NULL) {
        $CategoryScopes->where('c1.id', $country);
    }

    if ($cluster != NULL) {
        $CategoryScopes->where('cluster.id', $cluster);
    }

    if ($audit_scope != NULL) {
        $CategoryScopes->where('d1.id', $audit_scope);
    }

    if ($audit_protocol != NULL) {
        $CategoryScopes->where('d2.id', $audit_protocol);
    }

    if ($categories != NULL) {
        $CategoryScopes->where('cat.id', $categories);
    }

    if ($sub_categories != NULL) {
        $CategoryScopes->where('sc.id', $sub_categories);
    }

    $CategoryScopes->whereBetween('finding_addeds.start_date', [$start_date, $end_date]);

    $CategoryScopess = $CategoryScopes
        ->select('cat.id as category_id', 'cat.name as category_name', DB::raw('COUNT(finding_addeds.id_category) as category_count'))
        ->groupBy('finding_addeds.id_category', 'cat.id', 'cat.name')
        ->orderBy('cat.id', 'desc')
        ->get();

        $SubCategoryScopes = DB::table('finding_addeds')
        ->leftJoin('factories as f1', 'finding_addeds.id_factory', '=', 'f1.id')
        ->leftJoin('cities', 'f1.id_city', '=', 'cities.id')
        ->leftJoin('countries as c1', 'f1.country', '=', 'c1.id')
        ->leftJoin('cluster', 'c1.cluster_id', '=', 'cluster.id')
        ->leftJoin('lead_auditors as d1', 'finding_addeds.audit_scope', '=', 'd1.id')
        ->leftJoin('audit_programs as d2', 'finding_addeds.audit_protocol', '=', 'd2.id')
        ->leftJoin('categories as cat', 'finding_addeds.id_category', '=', 'cat.id')
        ->leftJoin('sub_categories as sc', 'finding_addeds.id_sub_category', '=', 'sc.id');

        // Apply same filters
        if ($city != NULL) {
            $SubCategoryScopes->where('cities.id', $city);
        }

        if ($country != NULL) {
            $SubCategoryScopes->where('c1.id', $country);
        }

        if ($cluster != NULL) {
            $SubCategoryScopes->where('cluster.id', $cluster);
        }

        if ($audit_scope != NULL) {
            $SubCategoryScopes->where('d1.id', $audit_scope);
        }

        if ($audit_protocol != NULL) {
            $SubCategoryScopes->where('d2.id', $audit_protocol);
        }

        if ($categories != NULL) {
            $SubCategoryScopes->where('cat.id', $categories);
        }

        if ($sub_categories != NULL) {
            $SubCategoryScopes->where('sc.id', $sub_categories);
        }

        $SubCategoryScopes->whereBetween('finding_addeds.start_date', [$start_date, $end_date]);

        $SubCategoryScopess = $SubCategoryScopes
        ->select('sc.id as sub_category_id', 'sc.name as sub_category_name', DB::raw('COUNT(finding_addeds.id_sub_category) as sub_category_count'))
        ->groupBy('finding_addeds.id_sub_category', 'sc.id', 'sc.name')
        ->orderBy('sc.id', 'desc')
        ->get();



        // dd($totalAuditsForAuditor);

        return response()->json([
            'status' => 1,
            'totalAuditsForAuditor' => $totalAuditsForAuditor,
            'AuditScope' => $AuditScope,
            'totalCriticality' => $totalCriticality,
            'criticalityCounts' => $criticalityCounts,
            'TotalCategories' => $total_categories,
            'TotalSubCategories' => $total_sub_categories,

            'totalAuditsForAuditorsCount' => $totalAuditsForAuditorsCount,
            'AuditScopes' => $AuditScopess,
            'totalCriticalitys' => $totalCriticalityss,
            'criticalityCountss' => $criticalityCountss,
            'CategoryScope' => $CategoryScopess,
            'SubCategoryScope' => $SubCategoryScopess,
        ]);
    }

    public function CharClusters()
    {   
        return view('chars.char_clusters');
    }

    public function getCharClusters($start_date = NULL, $end_date = NULL,Request $request)
    {

        // If no dates provided, default to today
        if (is_null($start_date) || is_null($end_date)) 
        {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d');
        }

        $totalAuditorsFTE = DB::table('users')
            ->whereBetween('created_at', [$start_date, $end_date]) // Apply date range filter
            ->where('type' , '=' , 'Auditor')
            ->where('status_auditor', '=', 'fte')
        ->count('id');

        $totalAuditorsFreelance = DB::table('users')
            ->whereBetween('created_at', [$start_date, $end_date]) // Apply date range filter
            ->where('type' , '=' , 'Auditor')
            ->where('status_auditor', '=', 'freelance')
        ->count('id');
        
        $totalAuditorsByCluster = DB::table('users')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->whereBetween('users.created_at', [$start_date, $end_date])
            ->where('users.type', 'Auditor')
            ->select(
                'cluster.name as name',
                DB::raw('SUM(CASE WHEN users.status_auditor = "FTE" THEN 1 ELSE 0 END) as total_fte'),
                DB::raw('SUM(CASE WHEN users.status_auditor = "freelance" THEN 1 ELSE 0 END) as total_freelance')
            )
            ->groupBy('cluster.name')
        ->get();

        return response()->json([
            'status' => 1,
            'totalAuditorsFTE' => $totalAuditorsFTE,
            'totalAuditorsFreelance' => $totalAuditorsFreelance,
            
            'totalAuditorsByCluster' => $totalAuditorsByCluster,
        ]);
    }

    public function CharAPSCA()
    {   
        return view('chars.char_apsca');
    }

    public function getCharAPSCA($start_date = NULL, $end_date = NULL)
    {

        // If no dates provided, default to today
        if (is_null($start_date) || is_null($end_date)) 
        {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d');
        }

        $totalAuditorsASCA = DB::table('users')
        ->join('apscas', 'users.id', '=', 'apscas.id_auditor')
            ->whereBetween('users.created_at', [$start_date, $end_date]) // Apply date range filter
            ->where('users.type' , '=' , 'Auditor')
            ->where('apscas.status', '=', 'ASCA')
        ->count('users.id');

        $totalAuditorsCSCA = DB::table('users')
        ->join('apscas', 'users.id', '=', 'apscas.id_auditor')
            ->whereBetween('users.created_at', [$start_date, $end_date]) // Apply date range filter
            ->where('users.type' , '=' , 'Auditor')
            ->where('apscas.status', '=', 'CSCA')
        ->count('users.id');
        
        $totalAuditorsByCluster = DB::table('users')
            ->join('apscas', 'users.id', '=', 'apscas.id_auditor')
            ->join('cluster', 'cluster.id', '=', 'users.cluster')
            ->whereBetween('users.created_at', [$start_date, $end_date])
            ->where('users.type', 'Auditor')
            ->select(
                'cluster.name as name',
                // 'apscas.status as status',
                DB::raw('SUM(CASE WHEN apscas.status = "ASCA" THEN 1 ELSE 0 END) as total_asca'),
                DB::raw('SUM(CASE WHEN apscas.status = "CSCA" THEN 1 ELSE 0 END) as total_csca')
            )
            ->groupBy('cluster.name')
        ->get();

        return response()->json([
            'status' => 1,
            'totalAuditorsASCA' => $totalAuditorsASCA,
            'totalAuditorsCSCA' => $totalAuditorsCSCA,
            
            'totalAuditorsByCluster' => $totalAuditorsByCluster,
        ]);
    }

    public function CharLeadAuditor()
    {   
        $leadAuditors = DB::table('lead_auditors')
        ->select('id','name')
        ->get();

        return view('chars.char_clusters_lead', ['leadAuditors' => $leadAuditors]);
    }

    public function getCharLeadAuditor($start_date = NULL, $end_date = NULL, $lead = NULL)
    {

        // If no dates provided, default to today
        if (is_null($start_date) || is_null($end_date)) 
        {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d');
        }

        $totalLeadByEmeaSocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', $lead)
            ->where('cluster.name', '=', 'EMEA')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        $totalLeadByChinaSocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', $lead)
            ->where('cluster.name', '=', 'CHINA')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        $totalLeadByS_asiaSocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', $lead)
            ->where('cluster.name', '=', 'S ASIA')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        $totalLeadBySE_asiaSocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', $lead)
            ->where('cluster.name', '=', 'SE ASIA')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        $totalLeadByAmericasSocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', $lead)
            ->where('cluster.name', '=', 'AMERICAS')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        $totalLeadByTurkeySocial = DB::table('audit_program_and_id_auditors')
            ->select(
                'audit_programs.name as audit_program_name',
                DB::raw('SUM(CASE WHEN audit_program_and_id_auditors.lead_auditor = "yes" THEN 1 ELSE 0 END) as total_lead')
            )
            ->join('audit_programs', 'audit_program_and_id_auditors.id_audit_program', '=', 'audit_programs.id')
            ->join('lead_auditors', 'audit_programs.lead_scope', '=', 'lead_auditors.id')
            ->join('users', 'audit_program_and_id_auditors.id_auditor', '=', 'users.id')
            ->join('cluster', 'users.cluster', '=', 'cluster.id')
            ->where('lead_auditors.id', '=', 1)
            ->where('cluster.name', '=', 'Turkey')
            ->whereBetween('audit_program_and_id_auditors.created_at', [$start_date, $end_date]) // Filtering by date range
            ->groupBy('audit_programs.name')
            ->orderBy('audit_programs.name', 'ASC')
        ->get();

        // dd($totalLeadByEmeaSocial);
        return response()->json([
            'status' => 1,
            'totalLeadByEmeaSocial' => $totalLeadByEmeaSocial,
            'totalLeadByChinaSocial' => $totalLeadByChinaSocial,
            'totalLeadByS_asiaSocial' => $totalLeadByS_asiaSocial,
            'totalLeadBySE_asiaSocial' => $totalLeadBySE_asiaSocial,
            'totalLeadByAmericasSocial' => $totalLeadByAmericasSocial,
            'totalLeadByTurkeySocial' => $totalLeadByTurkeySocial,
        ]);
    }
}
