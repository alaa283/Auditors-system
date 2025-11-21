@extends('layouts.general')

@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Add Auditor </title>
@endsection

@section('main_page')
@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'Coordinator'  || Auth::user()->type === 'ADMIN')
            @foreach ($SelectData as $data)
                <div class="row" style="width: 90%;margin: auto;">
                    <h3 class="text-center my-5" style="color:#f7812d">Update Auditor {{$data-> name}}</h3>
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>{{ session('success') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif 

                    <form action="" method="POST">
                        @csrf

                        <div class="container-fluid details-login">
                            <div class="row active mb-3">
                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{$data->name}}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"value="{{$data->email}}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid personal-details">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">STATUS</h3>

                            <div class="row justify-content-between active mb-3">

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Social" class="active">Social</label>
                                    <select name="social_auditor" class="form-control @error('social') is-invalid @enderror" placeholder="Social Auditor">
                                        <option selected="true" disabled> Choose Social</option>
                                        <option {{ $data->SocialAuditor == "Yes" ? 'selected' : '' }} value="yes">Yes</option>
                                        <option {{ $data->SocialAuditor == "No" ? 'selected' : '' }} value="no">No</option>
                                    </select>
                                    @error('social')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Active" class="active">Active</label>
                                    <select name="active_auditor" class="form-control @error('active') is-invalid @enderror" placeholder="Active">
                                        <option selected="true" disabled> Choose Active</option>
                                        <option {{ $data->ActiveAuditor == "ACTIVE" ? 'selected' : '' }} value="active">Active</option>
                                        <option {{ $data->ActiveAuditor == "NOT ACTIVE" ? 'selected' : '' }} value="not active">Not Active</option>
                                    </select>
                                    @error('active')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Status" class="active">Status</label>
                                    <select name="status_auditor" class="form-control @error('status_auditor') is-invalid @enderror" placeholder="Status">
                                        <option selected="true" disabled> Choose Status</option>
                                        <option {{ $data->StatusAuditor == "FTE" ? 'selected' : '' }} value="fte"> FTE</option>
                                        <option {{ $data->StatusAuditor == "FREELANCE" ? 'selected' : '' }} value="freelance">Freelance</option>
                                    </select> 
                                    @error('status_auditor')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid apsca">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">APSCA</h3>
                            <div class="row justify-content-between active mb-3">
                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="RegistrationNumber" class="active">Registration Number</label>
                                    <input type="text" name="Registration_number" class="form-control @error('Registration_number') is-invalid @enderror" value="{{$data -> RegistrationNumber}}">
                                    @error('Registration_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Status" class="active">Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror" placeholder="Status Auditor">
                                        <option selected="true" disabled> Choose Status</option>
                                        <option value="CSCA" {{ $data->Status == 'CSCA' ? 'selected' : '' }}>CSCA</option>
                                        <option value="ASCA" {{ $data->Status == 'ASCA' ? 'selected' : '' }}>ASCA</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="ExamStatus" class="active">Exam Status</label>
                                    <input type="text" name="Exam_status" class="form-control @error('Exam_status') is-invalid @enderror" value="{{$data->ExamStatus}}">
                                        @error('Exam_status')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid witness-audit-status">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Witness Audit Status</h3>

                            <div class="row justify-content-between active mb-3">
                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="NeedFollowUp" class="active">Most Recent Witness Audit Date</label>
                                    <input type="date" name="most_recent_witnessed_audit_date" class="form-control @error('most_recent_witnessed_audit_date') is-invalid @enderror" value="{{$data->MostDate}}">
                                        @error('most_recent_witnessed_audit_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="MostRecentWitnessAuditResult" class="active">Most Recent Witness Audit Result</label>
                                    <select name="most_recent_witnessed_audit_result" class="form-control @error('need_follow_up') is-invalid @enderror" value="{{$data->MostResult}}">
                                        <option selected="true" disabled> Most Recent Witness Audit Result</option>
                                        <option {{ $data->MostResult == 'yes' ? 'selected' : '' }} value="yes">Yes</option>
                                        <option {{ $data->MostResult == 'yes' ? 'selected' : '' }} value="no">No</option>
                                    </select>    
                                        @error('most_recent_witnessed_audit_result')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">   
                                    <label for="NeedFollowUp" class="active">Need Follow Up</label>
                                    <select name="need_follow_up" class="form-control @error('need_follow_up') is-invalid @enderror" value="{{$data->FollowUp}}">
                                        <option selected="true" disabled> Choose Need Follow up</option>
                                        <option {{ $data->FollowUp == 'yes' ? 'selected' : '' }} value="yes">Yes</option>
                                        <option {{ $data->FollowUp == 'no' ? 'selected' : '' }} value="no">No</option>
                                    </select>
                                        @error('need_follow_up')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="PlannedWitnessAuditDate" class="active">Planned Witness Audit Date</label>
                                    <input type="date" name="planned_witnessed_audit_date" class="form-control @error('planned_witnessed_audit_date') is-invalid @enderror" value="{{$data->PlannedDate}}">
                                        @error('planned_witnessed_audit_date')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid lead-auditor">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Lead Auditor</h3>

                            <div class="row justify-content-between active mb-3">
                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Social" class="active">Social</label>
                                    <select name="social_1" id="social_1" class="form-control @error('social_1') is-invalid @enderror" >
                                        <option selected="true" disabled> Choose Social</option>
                                        <option {{ $data->Social == 'Yes' || $data->Social == 'Lead' ? 'selected' : '' }} value="Yes">Yes</option>
                                        <option {{ $data->Social == 'No' ? 'selected' : '' }} value="No">No</option>
                                        <option {{ $data->Social == 'Team member' ? 'selected' : '' }} value="Team member">Team member</option>
                                    
                                    </select>
                                        @error('social_1')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Social" class="active">Environmenta</label>
                                    <select name="environmental_2" id="environmental_2" class="form-control @error('environmental_1') is-invalid @enderror" >
                                        <option selected="true" disabled> Choose Environmental</option>
                                        <option {{ $data->Environmental == 'Yes' || $data->Environmental == 'Lead' ? 'selected' : '' }} value="Yes">Yes</option>
                                        <option {{ $data->Environmental == 'No' ? 'selected' : '' }} value="No">No</option>
                                        <option {{ $data->Environmental == 'Team member' ? 'selected' : '' }} value="Team member">Team member</option>
                                    </select>
                                    @error('environmental_1')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Security" class="active">Security</label>
                                    <select name="security_3" id="security_3" class="form-control @error('security_1') is-invalid @enderror" >
                                        <option selected="true" disabled> Choose Security</option>
                                        <option {{ $data->Security == 'Yes' || $data->Security == 'Lead' ? 'selected' : '' }} value="Yes">Yes</option>
                                        <option {{ $data->Security == 'No' ? 'selected' : '' }} value="No">No</option>
                                        <option {{ $data->Security == 'Team member' ? 'selected' : '' }} value="Team member">Team member</option>
                                    </select>
                                    @error('security_1')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <label for="Technical" class="active">Technical</label>
                                    <select name="technical_4" id="technical_4" class="form-control @error('technical_1') is-invalid @enderror" >
                                        <option selected="true" disabled> Choose Security</option>
                                        <option {{ $data->Technical == 'Yes' || $data->Technical == 'Lead' ? 'selected' : '' }} value="Yes">Yes</option>
                                        <option {{ $data->Technical == 'No' ? 'selected' : '' }} value="No">No</option>
                                        <option {{ $data->Technical == 'Team member' ? 'selected' : '' }} value="Team member">Team member</option>
                                    </select> 
                                    @error('technical_1')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid social">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Social</h3>

                            <div class="row active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="ics_s" id="ics_s" @if($data->ICS_Social == 'Yes') checked @endif style="font-size: 22px">
                                    <label class="form-check-label" for="ICS" style="font-size: 25px;">ICS</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="coc" id="coc" @if($data->CoC == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="COC" style="font-size: 25px;">COC</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="bsci" id="bsci" @if($data->BSCI == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="BSCI" style="font-size: 25px;">BSCI</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="smeta" id="smeta" @if($data->SMETA == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="SMETA" style="font-size: 25px;">SMETA</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="slcp" id="slcp" @if($data->SLCP == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="SLCP" style="font-size: 25px;">SLCP</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="psci" id="psci" @if($data->PSCI == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="PSCI" style="font-size: 25px;">PSCI</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="msas" id="msas" @if($data->MSA_S == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="MSAS" style="font-size: 25px;">Eurofins MSA-S</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="wrap" id="wrap" @if($data->WRAP == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="WRAP" style="font-size: 25px;">WRAP</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-3 col-md-4 col-sm-12">
                                    <input class="form-check-input" type="checkbox" name="rpa" id="rpa" @if($data->RBA == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="RPA" style="font-size: 25px;">RPA</label>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid environmental">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Environmental</h3>

                            <div class="row justify-content-between active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="cpa" type="checkbox" id="cpa" @if($data->CPA == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="CPA" style="font-size: 20px;">Eurofins CPA</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="ics_e" type="checkbox" id="ics_e" @if($data->ICS_Environmental == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ICS" style="font-size: 20px;">ICS</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="auchan" type="checkbox" id="auchan" @if($data->Auchan == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="Auchan" style="font-size: 20px;">Auchan</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="HiggFEMGeneralVerifier" type="checkbox" id="HiggFEMGeneralVerifier" @if($data->Higg_FEM_General_Verifier == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HiggFEMGeneralVerifier" style="font-size: 20px;">Higg FEM General Verifier</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="HiggFEMChemicalspecialist" type="checkbox" id="HiggFEMChemicalspecialist" @if($data->Higg_FEM_Chemical_specialist == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HiggFEMChemicalspecialist" style="font-size: 20px;">Higg FEM Chemical specialist</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="ETPAudit" type="checkbox" id="ETPAudit" @if($data->ETP_Audit == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ETPAudit" style="font-size: 20px;">ETP Audit</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="Cr6Audit" type="checkbox" id="Cr6Audit" @if($data->Cr6_Audit == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="Cr6Audit" style="font-size: 20px;">Cr6 Audit</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="EnergyAuditor" type="checkbox" id="EnergyAuditor"  @if($data->Energy_auditor == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="EnergyAuditor" style="font-size: 20px;">Energy auditor</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="AmforiBEPIenv" type="checkbox" id="AmforiBEPIenv" @if($data->amfori_BEPI_env == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="AmforiBEPIenv" style="font-size: 20px;">amfori BEPI env</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="amforiBEPIChemicalMgmt" type="checkbox" id="amforiBEPIChemicalMgmt" @if($data->amfori_BEPI_Chemical_Mgmt == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="amforiBEPIChemicalMgmt" style="font-size: 20px;">amfori BEPI Chemical Mgmt</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="ZDHC_CM" type="checkbox" id="ZDHC_CM" @if($data->ZDHC_CM == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ZDHC_CM" style="font-size: 20px;">ZDHC CM</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="ZDHC_top_10_issues" type="checkbox" id="ZDHC_top_10_issues" @if($data->ZDHC_top_10_issues == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ZDHC_top_10_issues" style="font-size: 20px;">ZDHC top 10 issues</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="HUGO_BOSS" type="checkbox" id="HUGO_BOSS" @if($data->HUGO_BOSS == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HUGO_BOSS" style="font-size: 20px;">HUGO BOSS</label>
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid security-audits">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Security Audits</h3>

                            <div class="row active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="scan" type="checkbox" id="scan" @if($data->SCAN == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="SCAN" style="font-size: 20px;">SCAN</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="OtherSecurity" type="checkbox" id="OtherSecurity" @if($data->Other_Security == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="OtherSecurity" style="font-size: 20px;">Other Security</label>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid industry-experience">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Technical audit (Industry Experience)</h3>

                            <div class="row justify-content-between active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ApparelHomeTextileI01" type="checkbox" id="ApparelHomeTextileI01" @if($data->Apparel_Home == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ApparelHomeTextileI01" style="font-size: 20px;">Apparel & Home Textile (I01)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="TrimsAccessoriesApparelI02" type="checkbox" id="TrimsAccessoriesApparelI02" @if($data->Trims_Accessories == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="TrimsAccessoriesApparelI02" style="font-size: 20px;">Trims & Accessories - Apparel (I02)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="FabricI03" type="checkbox" id="FabricI03" @if($data->Fabric == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="FabricI03" style="font-size: 20px;">Fabric (I03)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="LuggageCaseI04" type="checkbox" id="LuggageCaseI04" @if($data->Luggage_Case == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="LuggageCaseI04" style="font-size: 20px;">Luggage Case (I04)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="BagI05" type="checkbox" id="BagI05" @if($data->Bag == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="BagI05" style="font-size: 20px;">Bag (I05)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="HardwareToolsI06" type="checkbox" id="HardwareToolsI06" @if($data->Hardware_Tools == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HardwareToolsI06" style="font-size: 20px;">Hardware & Tools (I06)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="GeneralHardgoodsI07" type="checkbox" id="GeneralHardgoodsI07" @if($data->General_Hardgoods == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="GeneralHardgoodsI07" style="font-size: 20px;">General Hardgoods (I07)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ToysPlushI08" type="checkbox" id="ToysPlushI08" @if($data->Toys_Plush == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ToysPlushI08" style="font-size: 20px;">Toys - Plush (I08)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ToysEI09" type="checkbox" id="ToysEI09" @if($data->Toys_E == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ToysEI09" style="font-size: 20px;">Toys - E&E (I09)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ToysCosmeticsPaintDoughI10" type="checkbox" id="ToysCosmeticsPaintDoughI10" @if($data->Toys_Cosmetics == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ToysCosmeticsPaintDoughI10" style="font-size: 20px;">Toys - Cosmetics / Paint / Dough (I10)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ToysOthersI11" type="checkbox" id="ToysOthersI11" @if($data->Toys_Others == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ToysOthersI11" style="font-size: 20px;">Toys - Others (I11)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ElectricalElectronicProductsI12" type="checkbox" id="ElectricalElectronicProductsI12" @if($data->Electrical_Electronic == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ElectricalElectronicProductsI12" style="font-size: 20px;">Electrical & Electronic Products (I12)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="CandleCandleAccessoriesI13" type="checkbox" id="CandleCandleAccessoriesI13" @if($data->CandleCandleAccessories == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="CandleCandleAccessoriesI13" style="font-size: 20px;">Candle and Candle Accessories (I13)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="FootwearI14" type="checkbox" id="FootwearI14" @if($data->Footwear == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="FootwearI14" style="font-size: 20px;">Footwear (I14)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="FurnitureI15" type="checkbox" id="FurnitureI15" @if($data->Furniture == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="FurnitureI15" style="font-size: 20px;">Furniture (I15)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="HealthBeautyItemsI16" type="checkbox" id="HealthBeautyItemsI16" @if($data->HealthandBeautyItems == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HealthBeautyItemsI16" style="font-size: 20px;">Health and Beauty Items (I16)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="HomeDecorationHomeRenovationI17" type="checkbox" id="HomeDecorationHomeRenovationI17" @if($data->HomeDecoration == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="HomeDecorationHomeRenovationI17" style="font-size: 20px;">Home Decoration / Home Renovation (I17)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="KitchenwareI18" type="checkbox" id="KitchenwareI18" @if($data->Kitchenware == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="KitchenwareI18" style="font-size: 20px;">Kitchenware (I18)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="PackagingMaterialsI19" type="checkbox" id="PackagingMaterialsI19" @if($data->PackagingMaterials == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="PackagingMaterialsI19" style="font-size: 20px;">Packaging Materials (I19)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="PetSuppliesItemsI20" type="checkbox" id="PetSuppliesItemsI20" @if($data->PetSuppliesItems == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="PetSuppliesItemsI20" style="font-size: 20px;">Pet Supplies Items (I20)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="SportingGoodsI21" type="checkbox" id="SportingGoodsI21" @if($data->SportingGoods == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="SportingGoodsI21" style="font-size: 20px;">Sporting Goods (I21)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="StationeryArtMaterialsI22" type="checkbox" id="StationeryArtMaterialsI22" @if($data->StationeryAndArtMaterials == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="StationeryArtMaterialsI22" style="font-size: 20px;">Stationery and Art Materials (I22)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="FoodI23" type="checkbox" id="FoodI23" @if($data->Food == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="FoodI23" style="font-size: 20px;">Food (I23)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="LeatherI24" type="checkbox" id="LeatherI24" @if($data->Leather == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="LeatherI24" style="font-size: 20px;">Leather (I24)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="ChemicalI25" type="checkbox" id="ChemicalI25" @if($data->Chemical == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="ChemicalI25" style="font-size: 20px;">Chemical (I25)</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="Others" type="checkbox" id="Others" @if($data->Others == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="Others" style="font-size: 20px;">Others</label>
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid capability">
                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Technical Audit (Capability)</h3>

                            <div class="row active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <input class="form-check-input" name="claimed" type="checkbox" id="claimed" @if($data->Claimed == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="Claimed" style="font-size: 20px;">Claimed</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <input class="form-check-input" name="approved" type="checkbox" id="approved" @if($data->Approved == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="Approved" style="font-size: 20px;">Approved</label>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid trained-protocol">

                            <h3 class="text-light py-3 my-3" style="border-bottom: #ffffff 1px solid;display:inline-block">Technical Audit (Trained Protocol)</h3>

                            <div class="row justify-content-between active mb-3">
                                
                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="msat" type="checkbox" id="MSA-T" @if($data->MSA_T == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="MSA-T" style="font-size: 20px;">MSA-T</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-lg-6 col-md-12">
                                    <input class="form-check-input" name="EurofinsCustomerAuditProgram" type="checkbox" id="EurofinsCustomerAuditProgram" @if($data->EurofinsCustomerAuditProgram == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="EurofinsCustomerAuditProgram" style="font-size: 20px;">Eurofins' Customer Audit Program</label>
                                </div>

                                <div class="form-check form-switch mb-3 col-md-6 col-sm-12">
                                    <input class="form-check-input" name="EurofinsCustomerAuditProgramName" type="checkbox" id="EurofinsCustomerAuditProgramName" @if($data->EurofinsCustomerAuditProgramName == 'Yes') checked @endif style="font-size: 22px;">
                                    <label class="form-check-label" for="EurofinsCustomerAuditProgramName" style="font-size: 20px;">Eurofins' Customer Audit Program Name</label>
                                </div>

                            </div>
                        </div>

                        <div class="container-fluid div-submit">
                            <div class="row justify-content-end mb-5">
                                <div class="form-group mb-3 col-lg-4 col-md-4 col-sm-12">
                                    <input type="submit" value="submit" class="btn btn-primary ml-auto mt-2" style="float:right"/>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            @endforeach
        @endif
    @endif    
@endif       
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script>
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
        });

        $(document).ready(function(){

        $('#cluster').change(function(){
            var id_country = $(this).val();
            $.ajax({
                url: '{{url("/get_countries/")}}/' + id_country,
                type: 'post',
                dataType: 'json',
                success: function(response)
                {
                    $('#country').find('option:not(:first)').remove();
                    $('#city').find('option:not(:first)').remove();
                    if(response['clusters'].length > 0)
                {
                    $.each(response['clusters'],function(key,value){
                        $('#country').append("<option value='" +value['id']+"'>" + value['name']+"</option>");
                    })
                }
                }
            });
            // console.log(id_category);
        })

        $('#country').change(function(){
            var id_country = $(this).val();
            $.ajax({
                url: '{{url("/get_cities/")}}/' + id_country,
                type: 'post',
                dataType: 'json',
                success: function(response)
                {
                    $('#city').find('option:not(:first)').remove();
                    if(response['cities'].length > 0)
                {
                    $.each(response['cities'],function(key,value){
                        $('#city').append("<option value='" +value['id']+"'>" + value['name']+"</option>");
                    })
                }
                }
            });
            // console.log(id_category);
        })

    });
    </script>

    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");

        togglePassword.addEventListener("click", function () {
        
        // toggle the type attribute
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // toggle the eye icon
        this.classList.toggle('fa-eye');
        });
    </script>
@endsection