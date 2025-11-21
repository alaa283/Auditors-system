@extends('layouts.general')

@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Analysis Audits </title>
@endsection

@section('main_page')
@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'Coordinator'  || Auth::user()->type === 'ADMIN')
            <div class="row" style="width: 80%;margin: auto;">
                <h3 class="text-center my-5" style="color:#f7812d">Auditor Audits</h3>
                    <div class="row active mb-3">
                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <label class="active" for="NameAuditor">Name Auditor</label>
                            <select name="id_auditor" id="id_auditor" class="form-control" >
                                <option selected="true" disabled> Choose Name</option>
                                <option value="null"> All Audtior</option>
                                @foreach ($auditors as $auditor)
                                    <option value="{{$auditor -> id}}"> {{$auditor -> name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <label class="active" for="StartDate">Start Date</label>
                            <input type="date" id="start_date" class="form-control" placeholder="Start Date">
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12">
                            <label class="active" for="EndDate"> End Date</label>
                            <input type="date" id="end_date" class="form-control" placeholder="End Date">
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="cluster-1" style="display:none;">
                            <label class="active" for="Cluster"> Cluster</label>
                            <select name="cluster" id="cluster" class="form-control" >
                                <option selected="true" value="null"> Choose Cluster</option>
                                @foreach ($clusters as $cluster)
                                    <option value="{{$cluster -> id}}"> {{$cluster -> name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="country-2" style="display:none;">
                            <label class="active" for="Country"> Country</label>
                            <select name="country" id="country" class="form-control">
                                <option selected="true" value="null"> Choose Country</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="city-3" style="display:none;">
                            <label class="active" for="City"> City</label>
                            <select name="city" id="city"  class="form-control">
                                    <option selected="true" value="null"> Choose City</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="AuditProgram" style="display:none;">
                            <label for="AuditProgram" class="active"> Audit Program</label>
                            <select name="audit_scope" id="audit_program" class="form-control" style="display: inline-block;">
                                <option selected="true" value="null"> Choose Audit Program</option>
                                @foreach ($audit_scopes as $audit_scope)
                                    <option value="{{$audit_scope -> id}}"> {{$audit_scope -> name}}</option>
                                @endforeach     
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="AuditProtocol" style="display:none;">
                            <label for="AuditProtocol" class="active"> Audit Protocol</label>
                            <select name="audit_protocol" id="audit_protocol" class="form-control" style="display: inline-block;">
                                <option selected="true" value="null"> Choose Audit Program</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="Category" style="display:none;">
                            <label for="Category" class="active">Category</label>
                            <select name="category" id="category" class="form-control" style="display: inline-block;">
                                <option selected="true" value="null"> Choose Category</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12" id="SubCategory" style="display:none;">
                            <label for="SubCategory" class="active">Sub Category</label>
                            <select name="sub_category" id="sub_category" class="form-control" style="display: inline-block;">
                                <option selected="true" value="null"> Choose Sub Category</option>
                            </select>
                        </div>

                        <div class="form-group col-lg-4 col-md-5 col-sm-12 mt-4">
                            <button class="btn btn-primary" id="filter">Filter</button>
                        </div>
                    </div>
                    
                    <div class="bg-white w-100 rounded mt-5 p-5">
                        <div class="row"> 
                            <canvas id="myChart1" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart2" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart3" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart4" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart5" style="width:100%;"></canvas>
                        </div>

                        <div class="row"> 
                            <canvas id="myChart6" style="width:100%;"></canvas>
                        </div>
                    </div>
            </div>
        @endif
    @endif    
@endif       
@endsection
@section('scripts')
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script> -->

<script src="{{asset('assets_bootstrap/js/chart.js')}}"></script>

<script src="{{asset('assets_bootstrap/js/jQuery-3.7.1.js')}}"></script>
<script src="{{asset('assets_bootstrap/js/char_auditor.js')}}"></script>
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
    </script>    <script>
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
@endsection