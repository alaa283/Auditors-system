@extends('layouts.general')

@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Analysis Cluster </title>
@endsection

@section('main_page')
@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'Coordinator'  || Auth::user()->type === 'ADMIN')
            <div class="row" style="width: 80%;margin: auto;">
                <h3 class="text-center my-5" style="color:#f7812d">Number of Auditors per Program per Cluster</h3>
                   
                <div class="container-fluid">
                    <div class="row justify-content-around mb-3">                         
                        <div class="form-group col-lg-3 col-md-5 col-sm-12">
                            <label class="active" for="StartDate">Start Date</label>
                            <input type="date" id="start_date" class="form-control" placeholder="Start Date">
                        </div>

                        <div class="form-group col-lg-3 col-md-5 col-sm-12">
                            <label class="active" for="EndDate"> End Date</label>
                            <input type="date" id="end_date" class="form-control" placeholder="End Date">
                        </div>

                        <div class="form-group col-lg-3 col-md-5 col-sm-12">
                            <label class="active" for="Lead"> Audit Scope</label>
                            <select class="form-control" id="lead">
                                <option selected disabled> Choose Audit Scope</option>
                                @foreach($leadAuditors as $leadAuditor)
                                    <option value="{{$leadAuditor -> id }}"> {{$leadAuditor -> name}} </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-lg-3 col-md-5 col-sm-12">
                            <button class="btn btn-primary mt-4" id="filter" style="padding: .5em 5em;">Filter</button>
                        </div>
                    </div>
                </div>
                    
                    <div class="bg-white w-100 rounded mt-5 p-5" style="overflow-x: scroll;">
                        <div class="row"> 
                            <canvas id="myChart1" style="width:100%;height:400px;"></canvas>
                        </div>

                        <table class="table table-bordered table-hover mt-5" id="table-lead" style="background-color:#ffffff;width: fit-content;display:none">
                            <thead>
                                <tr id ="thead-names" style="color:#21418C;">
                                    <th scope="col">#</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr id="emea">
                                    <th style="color:#21418C;">EMEA</th>
                                </tr>
                                <tr id="china">
                                    <th style="color:#21418C;">CHINA</th>
                                </tr>
                                <tr id="s_asia">
                                    <th style="color:#21418C;">S ASIA</th>
                                </tr>
                                <tr id="se_asia">
                                    <th style="color:#21418C;">SE ASIA</th>
                                </tr>
                                <tr id="americas">
                                    <th style="color:#21418C;">Americas</th>
                                </tr>
                                <tr id="turkey">
                                    <th style="color:#21418C;">Turkey</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
            </div>
        @endif
    @endif    
@endif       
@endsection
@section('scripts')

<script src="{{asset('assets_bootstrap/js/chart.js')}}"></script>

<script src="{{asset('assets_bootstrap/js/jQuery-3.7.1.js')}}"></script>

<script src="{{asset('assets_bootstrap/js/char_cluster_lead_auditor.js')}}"></script>

@endsection