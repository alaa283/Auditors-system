@extends('layouts.general')
@section('head')
    <meta name="_token" content="{{ csrf_token() }}" />
    <title> EuroFins - Add Factory </title>

    <style>
        input[type="file"] {
            display: none;
        }

        #custom-file {
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .custom-btn {
            background-color: #F7822E;
            color: white;
            padding: 10px 20px;
            border-radius: 9px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .custom-btn:hover {
            background-color: transparent;
            border: #F7822E 1px solid;
            color: #F7822E;
        }
    </style>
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
                 
                @elseif (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif 
                <form action="{{route('ImportFactoryStore')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="container-fluid d-flex justify-content-center">
                        <label for="file-upload" id="custom-file">Choose File</label>
                        <input id="file-upload" name="excal_factory" type="file">

                        <input type="submit" class="custom-btn" value="Import">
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

    <script>
        const fileInput = document.getElementById('file-upload');
        const CustomFile = document.getElementById('custom-file');

        fileInput.addEventListener('change', function() {
            if (fileInput.files.length > 0) {
                CustomFile.textContent = fileInput.files[0].name; // تحديث النص باسم الملف
            } else {
                CustomFile.textContent = 'Choose File'; // إعادة النص إلى الافتراضي إذا لم يتم اختيار ملف
            }
        });
    </script>
@endsection
