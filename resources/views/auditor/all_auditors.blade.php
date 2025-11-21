@extends('layouts.general')

@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - All Auditors </title>
@endsection

@section('main_page')
    @if (Route::has('login'))
        <div class="row" style="width: 80%;margin: auto;">
            <h3 class="text-center my-5" style="color:#f7812d">All Auditors</h3>
            <div class="bg-white p-4" style="border-radius:10px;">
                <table class="table table-hover">
                    <thead style="">
                        <tr style="color:#21418C;">
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Social</th>
                            <th scope="col">Active</th>
                            <th scope="col">Status</th>
                            <th scope="col">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($All_Auditors as $Auditor)
                            <tr>
                                <td>{{$Auditor -> name}}</td>
                                <td>{{$Auditor -> email}}</td>
                                <td>{{$Auditor -> social_auditor}}</td>
                                <td>{{$Auditor -> active_auditor}}</td>
                                <td>{{$Auditor -> status_auditor}}</td>
                                <td><a href="{{ route('UpdateAuditor',[$Auditor->id]) }}" class="btn btn-danger">Update</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div> 
    @endif       
@endsection