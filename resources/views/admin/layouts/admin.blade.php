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

   
    <script src="{{ asset('/backend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('/backend/js/popper.min.js') }}"></script>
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

    <!-- File manager -->
    <link href="{{ asset('vendor/file-manager/css/file-manager.css') }}" rel="stylesheet">
    <!-- Datepicker and Timepicker -->
    <script src="{{ asset('/backend/js/gijgo.min.js') }}" type="text/javascript"></script>
    <link href="{{ asset('/backend/css/gijgo.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('/backend/css/jqueryscripttop.css') }}" rel="stylesheet" type="text/css">
		<script src="{{ asset('/backend/js/jquery-ui.min.js') }}"></script>
		<link rel="stylesheet" href="{{ asset('/backend/css/jquery-ui.css') }}">

    <!-- CK Editor -->
    <script src="{{ asset('vendor/ckeditor/ckeditor.js') }}"></script>
 
    @yield('styles')
</head>

<body class="app header-fixed sidebar-fixed aside-menu-fixed pace-done sidebar-lg-show">
    <header class="app-header navbar">
       
        <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="#">
          <span class="navbar-brand-full">{{ config('app.name') }}</span>
          <span class="navbar-brand-minimized">{{ config('app.name') }}</span>
        </a>
        <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
            <span class="navbar-toggler-icon"></span>
        </button>

        <ul class="nav navbar-nav ml-auto">
            @if(count(config('panel.available_languages', [])) > 1)
                <li class="nav-item dropdown d-md-down-none">
                    <a class="nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        @foreach(config('panel.available_languages') as $langLocale => $langName)
                            <a class="dropdown-item" href="{{ url()->current() }}?change_language={{ $langLocale }}">{{ strtoupper($langLocale) }} ({{ $langName }})</a>
                        @endforeach
                    </div>
                </li>
            @endif
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item ">
            <span class="navbar-brand-full">{{ Auth::user()->name }}</span>
          </li> 
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <img src="{{url(Auth::user()->profiles?Auth::user()->profiles->avatar:'user.png')}}" width="40" height="40" class="rounded-circle">
            </a>
            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
              <a class="dropdown-item" href="{{ route('admin.profile.index') }}"><i class="fa fa-user" aria-hidden="true"></i> Edit Profile</a>
              <a href="{{ route('auth.change_password') }}" class="dropdown-item">
                  <i class="nav-icon fas fa-fw fa-key">
                  </i>
                  Change password
              </a>
              <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                  <i class="nav-icon fas fa-fw fa-sign-out-alt">
                  </i>
                  {{ trans('global.logout') }}
              </a>
            </div>
          </li>   
        </ul>
    </header>

    <div class="app-body">
        @include('admin.partials.menu')
        <main class="main">
            <div style="padding-top: 20px" class="container-fluid">
                @if(session('message'))
                    <div class="row mb-2">
                        <div class="col-lg-12">
                            <div class="alert alert-success" role="alert">{{ session('message') }}</div>
                        </div>
                    </div>
                @endif
                @if($errors->count() > 0)
                    <div class="alert alert-danger">
                        <ul class="list-unstyled">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
        <form id="logoutform" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
            {{ csrf_field() }}
        </form>
    </div>
    
    <script src="{{ asset('/backend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/backend/js/popper.min.js') }}"></script>
    <script src="{{ asset('/backend/js/coreui.min.js') }}"></script>
    <script src="{{ asset('/backend/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('/backend/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('/backend/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('/backend/js/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('/backend/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('/backend/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('/backend/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('/backend/js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('/backend/js/vfs_fonts.js') }}"></script>
    <script src="{{ asset('/backend/js/jszip.min.js') }}"></script>
    <script src="{{ asset('/backend/js/dataTables.select.min.js') }}"></script>
    <script src="{{ asset('/backend/js/moment.min.js') }}"></script>
    <script src="{{ asset('/backend/js/bootstrap-datetimepicker.min.js') }}"></script>
    <script src="{{ asset('/backend/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('/backend/js/dropzone.min.js') }}"></script>
    <script src="{{ asset('/backend/js/main.js') }}"></script>
    
    

    <script>
        $(function() {
  let copyButtonTrans = '{{ trans('global.datatables.copy') }}'
  let csvButtonTrans = '{{ trans('global.datatables.csv') }}'
  let excelButtonTrans = '{{ trans('global.datatables.excel') }}'
  let pdfButtonTrans = '{{ trans('global.datatables.pdf') }}'
  let printButtonTrans = '{{ trans('global.datatables.print') }}'
  let colvisButtonTrans = '{{ trans('global.datatables.colvis') }}'

  let languages = {
    'en': 'https://cdn.datatables.net/plug-ins/1.10.19/i18n/English.json'
  };

  $.extend(true, $.fn.dataTable.Buttons.defaults.dom.button, { className: 'btn' })
  $.extend(true, $.fn.dataTable.defaults, {
    language: {
      url: languages['{{ app()->getLocale() }}']
    },
    columnDefs: [{
        orderable: false,
        className: 'select-checkbox',
        targets: 0
    }, {
        orderable: false,
        searchable: false,
        targets: -1
    }],
    select: {
      style:    'multi+shift',
      selector: 'td:first-child'
    },
    order: [],
    scrollX: true,
    pageLength: 100,
    dom: 'lBfrtip<"actions">',
    buttons: [
      {
        extend: 'copy',
        className: 'btn-default',
        text: copyButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'csv',
        className: 'btn-default',
        text: csvButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'excel',
        className: 'btn-default',
        text: excelButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'pdf',
        className: 'btn-default',
        text: pdfButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'print',
        className: 'btn-default',
        text: printButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'colvis',
        className: 'btn-default',
        text: colvisButtonTrans,
        exportOptions: {
          columns: ':visible'
        }
      }
    ]
  });

  $.fn.dataTable.ext.classes.sPageButton = '';
});

    </script>
    @yield('scripts')
</body>

</html>
