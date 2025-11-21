@extends('layouts.general')

@section('head')
<title> EuroFins - Home </title>
@endsection

@section('main_page')
<div class="row div-white">
    @if (Route::has('login'))
        @auth
            @if(Auth::user()->type === 'ADMIN')
                <h1>Welcome back, Admin {{ Auth::user()->name }}</h1>
            @elseif(Auth::user()->type === 'Coordinator')
                <h1>Welcome back, Coordinator {{ Auth::user()->name }}</h1>
            @else
                <h1>Welcome back, Auditor {{ Auth::user()->name }}</h1>
            @endif
        @endif
    @endif
</div>

@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'ADMIN' || Auth::user()->type === 'Coordinator')
            <div class="parent">
                <div class="son-left">
                    <!-- <div class="div-white">
                        <h3>Total Auditors</h3>
                        <p style="color:#21418C;margin-top:1em;font-size:25px;font-weight:600;"><i class="fa-solid fa-users me-4"></i><span>{{ $users->count() }}</span></p>
                    </div> -->

                    <div class="div-white" style="position:relative">
                        <h3>Total Auditors</h3>
                        <p style="color:#21418C;margin-top:1em;font-size:25px;font-weight:600;"><i class="fa-solid fa-users me-4"></i><span>{{ $counts }}</span></p>
                        <p style="color:#4BCA26;margin-top:-1em;font-weight:600;position:absolute;right:3em;"><span>{{$name}}</span></p>
                    </div>
                </div>
            </div>
        @else
        @endif
    @endif
@endif

@endsection
