@extends('layouts.general')

@section('head')

<meta name="_token" content="{{ csrf_token() }}" />

<title> EuroFins - Add Finding </title>

<style>
    .form-section
    {
        display:none;
    }

    .form-section.current
    {
        display:inline;
    }

    .parsley-errors-list
    {
        color:red;
    }
</style>
@endsection

@php
    $selected1 = $finding_added->rating == 'Excellent' ? 'selected' : '';
    $selected2 = $finding_added->rating == 'Very Good' ? 'selected' : '';
    $selected3 = $finding_added->rating == 'Good' ? 'selected' : '';
    $selected4 = $finding_added->rating == 'Weak' ? 'selected' : '';
    
    $categories_nums = ['1', '2', '3', '4', '5', '6', '7', '8','9','10', '11', '12', '13', '14' , '15' ,'16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37'];
    $selected_categories_num = array_fill_keys($categories_nums, 'hhh'); // Default value for all categories

    // Check if each category ID matches the selected category ID
    foreach ($categories as $category) {
        if ($category->id == $finding_added->id_category) {
            $selected_categories_num[$category->id] = 'selected';
        }
    }
@endphp


@section('main_page')
<div class="row" style="width: 80%;margin: auto;">
    <h3 class="text-center my-5" style="color:#f7812d">Add Finding</h3>
    
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif    

        
    <nav>
        <div class="nav nav-tabs button-tabs" id="nav-tab" role="tablist">
            <button class="nav-link step0">Audit Details</button>
            <button class="nav-link step1">Finding Details</button>
            <button class="nav-link step2">Review Details</button>
        </div>
    </nav>

    <div class="tab-content" id="nav-tabContent" style="margin-top:5em">
        
        <form action="" method="post" class="finding-form">
            @csrf
            <div class="form-section">
                <div class="d-flex justify-content-between">
                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="StartDate">Start Date</label>
                        <input type="date" name="start_date" class="form-control" placeholder="Start Date" value="{{ $finding_added->start_date }}" disabled>

                    </div>

                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> End Date</label>
                        <input type="date" name="end_date" class="form-control @error('start_date') is-invalid @enderror" placeholder="End Date" value="{{ $finding_added->end_date }}" disabled>
                        @error('end_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> number of workers</label>
                        @foreach($factories as $factory)
                            <input type="number" class="form-control" value="{{$factory->Numbers}}"  readonly>
                        @endforeach
                                    
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> Audit Program</label>
                        <select class="form-control" id="program" style="display: inline-block;">
                            @foreach($audit_scope as $scope)
                                <option value="{{$scope->id}}">
                                    {{$scope->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> Factory name</label>
                        <select class="form-control" >
                            @foreach($factories as $factory)
                                <option value="{{$factory -> id_factory }}"> {{$factory -> Name}} </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> Factory Industry</label>
                        <select  class="form-control" >
                            @foreach($factories as $factory)
                                <option value="{{$factory -> IdIndustry }}"> {{$factory -> NameIndustry}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
            </div>

            <div class="form-section">
                <div class="d-flex justify-content-between">
                    <div class="form-group" style="width:40%">
                        <label class="active" for="EndDate"> Category</label>
                        
                        <select name="id_category" id="category" class="category-find form-control" value="{{ $finding_added->id_category }}">
                            <option value="{{ $finding_added->id_category = NULL }}"> Choose Category</option>
                                @foreach($categories as $category)
                                    @if( $category->id_lead_auditor == $finding_added->audit_scope)
                                        <option value="{{$category -> id}}" {{$selected_categories_num[$category->id]}}>{{$category->name}}</option>
                                    @endif
                                @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="width:40%">
                        <label class="active" for="EndDate">Sub Category</label>
                        <select name="id_sub_category" id="sub_category" class="form-control" value="{{ $finding_added->id_sub_category }}">
                            <option value="{{ $finding_added->id_sub_category = NULL }}"> Choose Sub Category</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <div class="form-group mt-3" style="width:50%">
                        <input type="search" class="form-control m-auto" id="search" placeholder="Enter issue Title" >
                    </div>
                </div>

                <div class="div-table mt-5">
                    <table class="table table-issue mt-5">
                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Issue Title</th>
                                <th scope="col">Criticality</th>   
                            </tr>
                        </thead>

                        <tbody class="all_data" id="content_find">
                           
                        </tbody>
                    </table>

                </div>

                <div class="form-group mb-5 ">
                    <input type="button" class="form-control m-auto" id="add_issues" value="Add Issues" style="width: 30% !important;">
                </div>

            </div>

            <div class="form-section">
                <div class="d-flex justify-content-around">
                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> Number of Observation</label>
                        <input type="number" name="number_of_Observation" min="1" id="number_of_Observation" class="form-control" value="{{ $finding_added->number_of_Observation }}" readonly>
                    </div>
                    <div class="form-group" style="width: 30%;">
                        <label class="active" for="EndDate"> Rating</label>
                         
                        <input type="text" name="rating" id="rating" class="form-control" value="{{ $finding_added->rating }}" readonly>

                    </div>
                </div>
                <div class="row">
                

                    <input type="hidden" name="status" id="status" value="finished">
                    
                    <div class="div-table mt-5">
                        <table class="table table-issue mt-5" id="issues_table">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Issue Title</th>
                                    <th scope="col">Criticality</th>
                                </tr>
                            </thead>
                            <tbody class="all_data2" id="content_find2">
            
                            </tbody>
                        </table>
                    </div>
                </div>
                    <div class="row">
                        <div class="form-group mb-5 ">
                            <input type="button" class="form-control m-auto" id="delete_issues" value="Delete" style="width: 30% !important;">
                        </div>
                    </div>
            </div>

            <div class="form-navigation d-flex justify-content-between my-4 align-items-center">
                <input type="button" class="pervious btn btn-primary float-start" value="Pervious">
                <input type="button" class="next btn btn-primary float-end" value="Next">
                <input type="submit" class="btn btn-success float-end" value="Submit">
            </div>
            
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{asset('assets_bootstrap/js/jQuery-3.7.1.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js" integrity="sha512-eyHL1atYNycXNXZMDndxrDhNAegH2BDWt1TmkXJPoGf1WLlNYt08CSjkqF5lnCRmdm3IrkHid8s2jOUY4NIZVQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{asset('assets_bootstrap/js/add_finding.js')}}"></script>
@endsection
