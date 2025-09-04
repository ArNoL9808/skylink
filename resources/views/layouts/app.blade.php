<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
@include('partials.app.header')
</head>
<body class="">
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
        <div id="app">
                @include('partials.app.sidebar')
                <div class="body-wrapper">
                    @include('partials.app.headerbar')
                    @yield('content')
                </div>
        </div>
    </div>
    @include('partials.app.javascript')
</body>
</html>
