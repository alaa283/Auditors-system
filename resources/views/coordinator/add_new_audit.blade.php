@extends('layouts.general')
@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Add Audit </title>
@endsection

@section('main_page')
@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'Coordinator' || Auth::user()->type === 'ADMIN')
            <div class="row" style="width: 80%;margin: auto;">
                <h3 class="text-center my-5" style="color:#f7812d">Add New Audit</h3>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif  
                <form action="{{route('FindingStore')}}" method="POST">
                    @csrf
                        <div class="container-fluid">
                            <div class="row justify-content-around mb-3">
                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="Code" class="active">Code</label>
                                    <input type="text" name="code" id="code" min="0" class="form-control @error('code') is-invalid @enderror" >
                                    @error('code')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="Factory" class="active"> Factory</label>
                                        <select name="id_factory" id="factory" class="form-control @error('id_factory') is-invalid @enderror" >
                                            <option selected="true" disabled> Choose Factory</option>
                                                @foreach ($factories as $factory)
                                                    <option value="{{$factory -> id}}"> {{$factory -> name}}</option>
                                                @endforeach
                                        </select>
                                        @error('id_factory')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">
                            <div class="row justify-content-around mb-3">
                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="Country" class="active"> Country</label>
                                    <select name="country" id="country" class="form-control" disabled>
                                    </select>
                                </div>

                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="Client" class="active"> Client Name</label>
                                        <select name="client" id="client" class="form-control" >
                                            <option selected="true" disabled> Choose Client</option>
                                            @foreach ($clients as $client)
                                                <option value="{{$client -> id}}"> {{$client -> name}}</option>
                                            @endforeach
                                        </select>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">
                            <div class="row justify-content-around mb-3">                         
                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label class="active" for="StartDate">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" placeholder="Start Date">
                                </div>

                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label class="active" for="EndDate"> End Date</label>
                                    <input type="date" name="end_date" class="form-control @error('start_date') is-invalid @enderror" placeholder="End Date">
                                    @error('end_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">                       
                            <div class="row justify-content-around mb-3">
                                
                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="Auditor" class="active"> Auditor</label>
                                    <select name="id_auditor" id="auditor" class="form-control @error('id_auditor') is-invalid @enderror" style="display: inline-block;">
                                        <option selected disabled> Choose Auditor</option>     
                                    </select>
                                    @error('id_auditor')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="AuditProgram" class="active"> Audit Program</label>
                                    <select name="audit_scope" id="audit_program" class="form-control" style="display: inline-block;">
                                        <option selected="true" disabled> Choose Audit Program</option>
                                        @foreach ($audit_scopes as $audit_scope)
                                                    <option value="{{$audit_scope -> id}}"> {{$audit_scope -> name}}</option>
                                        @endforeach     
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">
                            <div class="row justify-content-around mb-3">
                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="AuditProtocol" class="active"> Audit Protocol</label>
                                    <select name="audit_protocol" id="audit_protocol" class="form-control" style="display: inline-block;">
                                        <option selected="true" disabled> Choose Audit Program</option>
                                    
                                    </select>
                                </div>

                                <div class="form-group col-lg-4 col-md-5 col-sm-12">
                                    <label for="AuditType" class="active"> Audit Type</label>
                                    <select name="audit_type" id="audit_type" class="form-control" style="display: inline-block;">
                                        <option selected disabled> Choose Audit Program</option>
                                        <option value="Initial"> Initial</option>
                                        <option value="Re-audit"> Re-audit</option>
                                        <option value="Annul"> Annul</option>
                                        <option value="First follow up"> First follow up</option>
                                        <option value="Second follow up"> Second follow up</option>
                                        <option value="Special Scope"> Special Scope</option>
                                        <option value="Investigation"> Investigation</option>
                                        <option value="Others"> Others</option>

                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="container-fluid">
                            <div class="row justify-content-around mb-3">
                                <div class="form-group col-10">
                                    <label for="exampleFormControlTextarea1" class="form-label active">Comment</label>
                                    <textarea name="comment" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                                </div>
                            </div>
                        </div>

                
                        <div class="container-fluid">
                            <div class="row justify-content-around active mb-3">         
                                <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                    <input type="submit" value="submit" class="btn btn-primary ml-auto mt-2 " />
                                </div>
                                <div class="form-group col-lg-4 col-md-4 col-sm-12"></div>
                            </div>
                        </div>


                </form>
            </div>
        @endif
    @endif
@endif    
@endsection

@section('scripts')
    <script src="{{asset('assets_bootstrap/js/jQuery-3.7.1.js')}}"></script>
    <script src="{{asset('assets_bootstrap/js/js_add_new_audit.js')}}"></script>
@endsection