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
                <h3 class="text-center my-5" style="color:#f7812d">Number of Auditors – Employment Type</h3>
                   
                <div class="container-fluid">
                    <div class="row justify-content-around mb-3">                         
                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <label class="active" for="StartDate">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" placeholder="Start Date">
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <label class="active" for="EndDate"> End Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" placeholder="End Date">
                        </div>

                        
                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <button class="btn btn-primary mt-4" id="filter" style="padding: .5em 5em;">Filter</button>
                        </div>
                    </div>
                </div>
                    
                    <div class="bg-white w-100 rounded mt-5 p-5">
                        <div class="row"> 
                            <canvas id="myChart1" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart2" style="width:100%;"></canvas>
                        </div>
                    </div>
            </div>
        @endif
    @endif    
@endif       
@endsection
@section('scripts')

<script src="{{asset('assets_bootstrap/js/chart.js')}}"></script>

<script src="{{asset('assets_bootstrap/js/jQuery-3.7.1.js')}}"></script>

<script src="{{asset('assets_bootstrap/js/char_cluster_status.js')}}"></script>

@endsection