<title>Login - EuroFins</title>
<link rel="shortcut icon" href="{{asset('assets_bootstrap/images/logo.png')}}" type="image/x-icon">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<x-guest-layout>

    <div class="col-md-12">
        <p style="text-align:center;color:#F5832A;font-weight:500;font-size:20px;margin-top:5em">Welcome to</p>
        <div style="display:flex;justify-content:center;">
            <img src="{{asset('assets_bootstrap/images/logo.png')}}" style="width:30%;" alt="">
        </div>
    </div>
    <x-validation-errors class="mb-4" />
    <form name="frm-login" method="POST"action="{{route('login')}}">
        @csrf
        <div style="width:30%;margin:auto">
            <div class="form-group mb-2" >
                <input class="form-control" placeholder="Enter your email" type="email" name="email" :value="old('email') required autofocus" style="background-color:#ffffff !important;border:#70707078 solid 1px;border-radius:10px">
            </div>
            <div class="form-group mb-2">
                <input class="form-control" placeholder="Enter your password" type="password" name="password" required autocomplete="current-password" style="background-color:#ffffff !important;border:#70707078 solid 1px;border-radius:10px">
            </div>
            <div class="form-group d-flex justify-content-center">
                <input type="submit" class="btn btn-primary" name="submit" value="Login" required autocomplete="current-password" style="border-radius:10px;padding: .5em 4em;">
            </div>
        </div>
</form>
</x-guest-layout>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
