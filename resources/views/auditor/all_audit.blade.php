@extends('layouts.general')

@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - All Audits </title>
@endsection

@section('main_page')
    @if (Route::has('login'))
        @auth
            @if(Auth::user()->type === 'Auditor')
                <div class="row" style="width: 80%;margin: auto;">
                    <h3 class="text-center my-5" style="color:#f7812d">All Audits</h3>
                    <div class="bg-white p-4" style="border-radius:10px;">
                        <table class="table table-hover">
                            <thead style="">
                                <tr style="color:#21418C;">
                                    <th scope="col">Code</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">End Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Auditors</th>
                                    <th scope="col">Audit Program</th>
                                    <th scope="col">Edit Finding</th>
                                </tr>
                            </thead>
                            <tbody>
                                    @foreach ($all_audits as $audit)
                                        <tr>
                                            <td>{{$audit -> code}}</td>
                                            <td>{{$audit -> start_date}}</td>
                                            <td>{{$audit -> end_date}}</td>
                                            <td class="{{$audit -> status == 'pending' ? 'pending-status' : 'finish-status'}}">{{$audit -> status == 'pending' ? 'Pending' : 'Finish'}}</td>
                                            <td>{{$audit -> name}}</td>
                                            <td>
                                                @foreach ($audit_scopes as $scope)   
                                                        {{$audit -> audit_scope == $scope->id ? $scope->name : ''}}
                                                @endforeach
                                            </td>
                                            <td><a href="{{ route('add_finding',[$audit->id]) }}" class="btn btn-danger">Update</a></td>
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            @else
                <div class="row" style="width: 80%;margin: auto;">
                    <h3 class="text-center my-5" style="color:#f7812d">All Audits</h3>

                    <div class="bg-white p-4" style="border-radius:10px;">
                        <table class="table table-hover">
                            <thead style="">
                                <tr style="color:#21418C;">
                                    <th scope="col">Code</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">End Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Auditors</th>
                                    <th scope="col">Audit Program</th>
                                    @if(Auth::user()->type === 'ADMIN')
                                        <th scope="col">Edit Finding</th>
                                    @else 
                                        <!-- <th scope="col"></th> -->
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                    @foreach ($all_audits_admin as $audit)
                                        <tr>
                                            <td>{{$audit -> code}}</td>
                                            <td>{{$audit -> start_date}}</td>
                                            <td>{{$audit -> end_date}}</td>
                                            <td class="{{$audit -> status == 'pending' ? 'pending-status' : 'finish-status'}}">{{$audit -> status == 'pending' ? 'Pending' : 'Finish'}}</td>
                                            <td>{{$audit -> name}}</td>
                    
                                            <td>
                                                @foreach ($audit_scopes as $scope)   
                                                        {{$audit -> audit_scope == $scope->id ? $scope->name : ''}}
                                                @endforeach
                                            </td>
                                            
                                            @if(Auth::user()->type === 'ADMIN')
                                                <td><a href="{{ route('add_finding',[$audit->id]) }}" class="btn btn-danger">Update</a></td>
                                            @else 
                                                <!-- <td></td> -->
                                            @endif
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endif    
    @endif       
@endsection