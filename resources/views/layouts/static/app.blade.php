<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>Plans and pricing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesdesign" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('web/assets/images/favicon.ico') }}">

    <!-- jquery.vectormap css -->
    <link href="{{ asset('web/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css') }}"
        rel="stylesheet">

    <!-- morris.js -->
    <link rel="stylesheet" href="{{ asset('web/assets/libs/morris.js/morris.css') }}">

    <!-- DataTables -->
    <link href="{{ asset('web/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    <!-- Responsive datatable examples -->
    <link href="{{ asset('web/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}"
        rel="stylesheet">

    <!-- Bootstrap Css -->
    <link href="{{ asset('web/assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet">

    <!-- Icons Css -->
    <link href="{{ asset('web/assets/css/icons.min.css') }}" rel="stylesheet">

    <!-- App Css -->
    <link href="{{ asset('web/assets/css/app.min.css') }}" id="app-style" rel="stylesheet">


</head>

<body>
    @include('layouts.static.header')
    <main class="site-main" data-bs-spy="scroll" data-bs-target="#siteMenu" data-bs-root-margin="0px"
        data-bs-smooth-scroll="true" tabindex="0">
        @yield('content')
    </main>
    @include('layouts.include.scripts')

</body>

</html>