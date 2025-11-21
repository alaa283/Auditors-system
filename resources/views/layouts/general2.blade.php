<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">

<head>
    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
	<meta name="keywords" content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">
   
    <link rel="shortcut icon" href="{{asset('assets_bootstrap/images/logo.png')}}" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    
    @yield('head')
</head>

<body> 

<nav class="navbar navbar-expand-lg navbar-light position-relative" style="background-color:#ffffff;height: 70px;">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse position-absolute " id="navbarSupportedContent" style="right:5em">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="gap: 3em;font-size: 20px;color:#21418C;">
                    <li class="nav-item">
                    @if (Route::has('login'))
                        @auth
                                <a href="/home" style="text-decoration:none;color:#22418C">Profile</a>
                        @else
                                <a href="{{route('login')}}" style="text-decoration:none;color:#22418C">Login</a>
                        @endif
                    @endif
                    </li>
                </ul>
            </div>
        </div>
</nav>
@yield('header')

@yield('main_content')


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>