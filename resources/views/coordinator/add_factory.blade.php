@extends('layouts.general')
@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Add Factory </title>
@endsection

@section('main_page')
@if (Route::has('login'))
    @auth
        @if(Auth::user()->type === 'Coordinator'  || Auth::user()->type === 'ADMIN')
            <div class="container-fluid">
                <h3 class="text-center my-5" style="color:#f7812d">Add New Factory</h3>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif 
                <form action="{{route('FactoryStore')}}" method="POST">
                    @csrf

                    <div class="container-fluid">
                        <div class="row justify-content-around mb-3">
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="FactoryName" class="active">Factory Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Factory Name">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="EndDate" class="active"> Country</label>
                                    <select name="country" id="country" class="form-control" >
                                        <option selected="true" disabled> Choose Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{$country -> id}}"> {{$country -> name}}</option>
                                        @endforeach
                                    </select>
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row justify-content-around active mb-3">

                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="City" class="active"> City</label>
                                <select name="id_city" id="city" class="form-control @error('id_city') is-invalid @enderror">
                                    <option selected disabled> Choose City</option>
                                </select>
                                @error('id_city')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="NumberWorkers" class="active"> number of workers</label>
                                <input type="number" name="number_workers" min="1" class="form-control @error('number_workers') is-invalid @enderror" placeholder="number of workers" >
                                @error('number_workers')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="container-fluid">
                        <div class="row justify-content-around active mb-3">
                            <div class="form-group col-lg-4 col-md-4 col-sm-12">
                                <label for="EndDate" class="active"> Industry</label>
                                <select name="industry" id="industry" class="form-control @error('industry') is-invalid @enderror" >
                                    <option selected="true" disabled> Choose Industry</option>
                                    @foreach ($industries as $industry)
                                        <option value="{{$industry -> id}}"> {{$industry -> name}}</option>
                                    @endforeach
                                    @error('industry')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </select>
                            </div>
                            
                            <div class="form-group col-lg-4 col-md-4 col-sm-12"></div>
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
    <script src="{{asset('assets_bootstrap/js/js_add_client.js')}}"></script>
@endsection
