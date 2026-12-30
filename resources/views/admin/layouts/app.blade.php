<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="google-site-verification" content="uFepAUTMGGXEI_VVhIIE8ooALcNNiqqeW1niGNoHIKU"/>
    <meta name="description" content="First Women’s College in Sawantwadi,Sindhudurg and was affiliated to Shreemati Nathibai Damodar Thackersy Women’s University, Mumbai. This is three years DEGREE I.e. B. C. A."/>
    <meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"/>
    <link rel="canonical" href="http://wccsrbca.in/" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ config('app.name') }}" />
    <meta property="og:description" content="First Women’s College in Sawantwadi,Sindhudurg and was affiliated to Shreemati Nathibai Damodar Thackersy Women’s University, Mumbai. This is three years DEGREE I.e. B. C. A." />
    <meta property="og:url" content="http://wccsrbca.in/" />
    <meta property="og:site_name" content="Womens College Of Sawantwadi" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

    <link href="{{ asset('/backend/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/font-awesome.css') }}" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" rel="stylesheet" />
    <link href="{{ asset('/backend/css/jquery.dataTables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/buttons.dataTables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/select.dataTables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/coreui.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/bootstrap-datetimepicker.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/dropzone.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('/backend/css/custom.css') }}" rel="stylesheet" />
    @yield('styles')
</head>

<body class="header-fixed sidebar-fixed aside-menu-fixed aside-menu-hidden login-page">
    <div class="app flex-row align-items-center">
        <div class="container">
            @yield("content")
        </div>
    </div>
    @yield('scripts')
</body>

</html>
