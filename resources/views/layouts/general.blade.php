<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">

    <link rel="shortcut icon" href="{{asset('assets_bootstrap/images/logo.png')}}" type="image/x-icon">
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
    <link href="{{asset('assets_bootstrap/fontawesome-free-6.5.2-web/css/all.css')}}" rel="stylesheet" >
    <link href="{{asset('assets_bootstrap/css/style.css')}}" rel="stylesheet" >
    @yield('head')

    <style>
        button#dropdownMenuButton1 {
            color: #21418C;
        }
        
        .btn-check:focus+.btn, .btn:focus {
        
            box-shadow: none;
        }
    </style>
</head>

<body> 

<nav class="navbar navbar-expand-lg navbar-light position-relative" style="background-color:#ffffff">
        <div class="container-fluid">
            <img src="{{asset('assets_bootstrap/images/logo.png')}}" class="d-block" alt="..." style="width:10%">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse position-absolute " id="navbarSupportedContent" style="right:5em">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0" style="gap: 3em;font-size: 20px;color:#21418C;">
                <li class="nav-item" >
                <i class="fa-solid fa-gear"></i>
                </li>
                <li class="nav-item">
                    <div class="dropdown">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-user"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                <li> 
                                    <form action="{{route('logout')}}" method="post">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" style="text-decoration: none;color: #21418C;"
                                                onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                            </ul>
                        </div>
                    </div>
                
                </li>
                <li class="nav-item">
                <i class="fa-regular fa-bell"></i>
                </li>

            </ul>
            </div>
        </div>
</nav>
    @yield('header')
    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0" style="background-color:#ffffff">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="/" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
                        <span class="fs-5 d-none d-sm-inline">Dashboard</span>
                    </a>
                    @if (Route::has('login'))
                        @auth
                            @if(Auth::user()->type === 'ADMIN')

                                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start navsidebar" id="menu">
                                    
                                    <li class="nav-item">
                                        <a href="{{route('home')}}" class="nav-link align-middle px-0 {{ Request::is('home') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-house"></i>
                                            <span class="ms-1 d-none d-sm-inline">Home</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-user"></i>
                                            <span class="ms-1 d-none d-sm-inline">Profile</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('auditor')}}" class="nav-link px-0 align-middle {{ Request::is('add-auditor') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-user-plus"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add new auditor</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('client')}}" class="nav-link px-0 align-middle {{ Request::is('add-client') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add client</span>
                                        </a>
                                    </li>

                                    <li class="nav-item dropdown-chars">
                                        <a href="#sub-menu-nav-factory" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-chart-line"></i>
                                            <span class="ms-1 d-none d-sm-inline">Factory</span>
                                        </a>
                                    </li>

                                    <li class="sub-menu-nav sub-menu-nav-factory">
                                        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start navsidebar">
                                            <li class="nav-item">
                                                <a href="{{route('factory')}}" class="nav-link px-0 align-middle {{ Request::is('add-factory') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-pen"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Add factory</span>
                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="{{route('import_factory')}}" class="nav-link px-0 align-middle {{ Request::is('import-factory') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-pen"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Import factory</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item dropdown-chars">
                                        <a href="#sub-menu-nav-audit" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-chart-line"></i>
                                            <span class="ms-1 d-none d-sm-inline">Audits</span>
                                        </a>
                                    </li>

                                    <li class="sub-menu-nav sub-menu-nav-audits ">
                                        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start navsidebar">
                                            <li class="nav-item">
                                                <a href="{{route('AddNewAudit')}}" class="nav-link px-0 align-middle {{ Request::is('add-newAudit') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-pen"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Add New Audit</span>
                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="{{route('import_audit')}}" class="nav-link px-0 align-middle {{ Request::is('import-audit') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-pen"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Import Audit</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>





                                    <li class="nav-item">
                                        <a href="{{route('AllAudits')}}" class="nav-link px-0 align-middle {{ Request::is('add-finding/*') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add finding</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('AllAudits')}}" class="nav-link px-0 align-middle {{ Request::is('all-audits') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-qrcode"></i>
                                            <span class="ms-1 d-none d-sm-inline">All Audits</span>
                                        </a>
                                    </li>

                                    <li class="nav-item dropdown-chars">
                                        <a href="#sub-menu-nav" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-chart-line"></i>
                                            <span class="ms-1 d-none d-sm-inline">Analysis</span>
                                        </a>
                                    </li>

                                    <li class="sub-menu-nav ">
                                        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start navsidebar">
                                            <li class="nav-item">
                                                <a href="{{route('AnalysisAuditor')}}" class="nav-link px-0 align-middle {{ Request::is('analysis-auditor') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-caret-right"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Audits Analysis</span>
                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="{{route('AnalysisClusters')}}" class="nav-link px-0 align-middle {{ Request::is('analysis-clusters') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-caret-right"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Number of Auditors Analysis</span>
                                                </a>
                                            </li>

                                            <li class="nav-item">
                                                <a href="{{route('AnalysisAPSCA')}}" class="nav-link px-0 align-middle {{ Request::is('analysis-APSCA') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-caret-right"></i>
                                                    <span class="ms-1 d-none d-sm-inline">APSCA Analysis</span>
                                                </a>
                                            </li>
  
                                            <li class="nav-item">
                                                <a href="{{route('AnalysisLeadAuditor')}}" class="nav-link px-0 align-middle {{ Request::is('analysis-lead-auditor') ? 'active' : '' }}" style="color:#21418C;">
                                                    <i class="fa-solid fa-caret-right"></i>
                                                    <span class="ms-1 d-none d-sm-inline">Lead Auditor Analysis</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('SelectAuditor')}}" class="nav-link px-0 align-middle {{ Request::is('all-auditors') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-list-ul"></i>
                                            <span class="ms-1 d-none d-sm-inline">View all auditors</span>
                                        </a>
                                    </li>
                                </ul>
                            @elseif(Auth::user()->type === 'Coordinator')

                                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                                    
                                    <li class="nav-item">
                                        <a href="{{route('home')}}" class="nav-link align-middle px-0 {{ Request::is('home') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-house"></i>
                                            <span class="ms-1 d-none d-sm-inline">Home</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-user"></i>
                                            <span class="ms-1 d-none d-sm-inline">Profile</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('auditor')}}" class="nav-link px-0 align-middle {{ Request::is('add-auditor') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-user-plus"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add new auditor</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('client')}}" class="nav-link px-0 align-middle {{ Request::is('add-client') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add client</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('factory')}}" class="nav-link px-0 align-middle {{ Request::is('add-factory') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add factory</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('AddNewAudit')}}" class="nav-link px-0 align-middle {{ Request::is('add-newAudit') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add New Audit</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('AllAudits')}}" class="nav-link px-0 align-middle {{ Request::is('all-audits') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-qrcode"></i>
                                            <span class="ms-1 d-none d-sm-inline">All Audits</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-regular fa-chart-bar"></i>
                                            <span class="ms-1 d-none d-sm-inline">Audits Analysis</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-list-ul"></i>
                                            <span class="ms-1 d-none d-sm-inline">View all auditors</span>
                                        </a>
                                    </li>
                                </ul>
                            @else

                                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                                    
                                    <li class="nav-item">
                                        <a href="{{route('home')}}" class="nav-link align-middle px-0 {{ Request::is('home') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-house"></i>
                                            <span class="ms-1 d-none d-sm-inline">Home</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="#" class="nav-link px-0 align-middle" style="color:#21418C;">
                                            <i class="fa-solid fa-user"></i>
                                            <span class="ms-1 d-none d-sm-inline">Profile</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{route('AllAudits')}}" class="nav-link px-0 align-middle {{ Request::is('add-finding') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-pen"></i>
                                            <span class="ms-1 d-none d-sm-inline">Add finding</span>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                    <a href="{{route('AllAudits')}}" class="nav-link px-0 align-middle {{ Request::is('all-audits') ? 'active' : '' }}" style="color:#21418C;">
                                            <i class="fa-solid fa-qrcode"></i>
                                            <span class="ms-1 d-none d-sm-inline">All Audits</span>
                                        </a>
                                    </li>
                                </ul>
                            @endif
                        @endif
                    @endif

                </div>
            </div>

            <div class="col-auto col-md-9 col-xl-10 px-sm-10 px-12">
                    @yield('main_page')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="{{asset('assets_bootstrap/js/scripts-sidebar.js')}}"></script>
    @yield('scripts')
</body>

</html>