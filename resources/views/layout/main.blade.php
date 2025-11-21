<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern,  html5, responsive">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Aplikasi Laravel')</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">

    <style>
    .btn-primary{
        background-color: cornflowerblue !important;
        color: white !important;
        border-color: cornflowerblue !important;
    }

    .btn-success{
        background-color: #23C980 !important;
        color: white !important;
        border-color: #23C980 !important;
    }

    .btn-success:hover{
        background-color: #10965B !important;
        color: white !important;
        border-color: #10965B !important;
    }

    .text-success{
          color: #23C980 !important;
    }


    .form-control{
          color: #333 !important;
    }

    .btn-dark-blue{
        background-color: #123658 !important;
        color: white !important;
        border-color: #123658 !important;
    }

    .btn-dark-blue:hover{
        background-color: #1B2850 !important;
        color: white !important;
        border-color: #1B2850 !important;
    }

    .text-dark-blue {
        color: #1B2850 !important;
    }
    .text-orange{
        color: #FFA500 !important;
    }
    .invalid-text{
        color: red;
        font-size: 12px;
    }
    .mytable td{
        font-size: 14px;
        padding: 5px;
        color: #777;
    }
    </style>
</head>
<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">

        {{-- Header --}}
       @include('layout.partials.header')

        {{-- Menu --}}
       @include('layout.partials.menu')


        <div class="page-wrapper pagehead">
            <div class="content">
                    {{-- Breadcrumb --}}
                    @include('layout.partials.breadcrumb')


                    @yield('content')
            </div>
        </div>
 </div>


    <script src="{{asset('js/jquery-3.6.0.min.js')}}"></script>
    <script src="{{asset('js/feather.min.js')}}"></script>
    <script src="{{asset('js/jquery.slimscroll.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/select2/js/select2.min.js')}}"></script>
    <script src="{{asset('js/script.js')}}"></script>

    @stack('scripts')
</body>
</html>
