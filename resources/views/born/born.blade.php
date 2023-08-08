<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Maa Hospital || Certificate</title>

  <meta name="description" content="Druglix - Pharmacy Management System" />
  <meta name="author" content="techlozi" />
  <meta name="robots" content="noindex, nofollow" />

  <!-- Favicons -->
  <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />

  <!-- Google fonts -->
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />

  <!-- AppUI CSS stylesheets -->
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" />
  <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}" />
  <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}" />
  <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}" />
  <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}" />
  <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}" />
  <!-- End Stylesheets -->
  @toastr_css
</head>

<body class="app-ui layout-has-drawer layout-has-fixed-header">
  <div class="app-layout-canvas">
    <div class="app-layout-container">

      <!-- Drawer -->
      @include("nav")
      <!-- End drawer -->

      <!-- Header -->
      <header class="app-layout-header">
        <nav class="navbar navbar-default">
          <div class="container-fluid">
            <div class="navbar-header">
              <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout" data-action="sidebar_toggle">
                <span class="sr-only">Toggle drawer</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <span class="navbar-page-title">

                Create Certificate
              </span>
            </div>

            <div class="collapse navbar-collapse" id="header-navbar-collapse">

            </div>
          </div>
          <!-- .container-fluid -->
        </nav>
        <!-- .navbar-default -->
      </header>
      <!-- End header -->

      <main class="app-layout-content">

        <!-- Page Content -->
        <div class="container-fluid p-y-md">
          <div class="row">
            <div class="col-md-12">
              <!-- Condensed Table -->
              <div class="card">
                <ul class="nav nav-tabs" data-toggle="tabs">
                  <li class="active">
                    <a href="#btabs-static-home">Birth Certificate</a>
                  </li>
                  <li>
                    <a href="#btabs-static-profile">Death Certificate</a>
                  </li>
                  <li>
                    <a href="#btabs-static-discharge">Discharge Certificate</a>
                  </li>
                  <li class="pull-right">
                    <a href="#btabs-static-settings" data-toggle="tooltip" title="Settings"><i class="ion-ios-gear-outline"></i></a>
                  </li>
                </ul>
                <div class="card-block tab-content">
                  <div class="tab-pane active" id="btabs-static-home">
                    <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                      <thead>
                        <tr>
                          <th class="text-center"></th>
                          <th>Newborn ID</th>
                          <th>Birth Day</th>
                          <th>Mother</th>
                          <th>Mother ID</th>
                          <th>Father</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php($i=1)
                        @foreach ($born as $born)
                            <tr>
                                <td class="text-center">{{$i++}}</td>
                                <td>BC-{{$born->id}}</td>
                                <td>{{$born->birth_date}}</td>
                                <td>{{$born->m_name}}</td>
                                <td>{{$born->mother_patient_id}}</td>
                                <td>{{$born->f_name}}</td>
                                <td class="text-center">
                                  <div class="btn-group">
                                    <a href="{{ route('edit_born', $born->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>
                                    <a href="{{ route('born_profile', $born->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="fa fa-file-text-o"></i></button></a>
                                    <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$born->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                    <form id="delete-{{$born->id}}" method="post" action="{{route('destory_born',$born->id)}}" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                  </div>
                                </td>
                            </tr>
                        @endforeach  
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane" id="btabs-static-profile">
                    <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                      <thead>
                        <tr>
                          <th class="text-center"></th>
                          <th>Death ID</th>
                          <th>D of Death</th>
                          <th>Patient</th>
                          <th>Under (Dr.)</th>
                          <th>Relative</th>
                          <th>Relative Phone</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php($i=1)
                        @foreach ($death as $death)
                            <tr>
                                <td class="text-center">{{$i++}}</td>
                                <td>DC-{{$death->id}}</td>
                                <td>{{$death->death_date}}</td>
                                <td>{{$death->name}}</td>
                                <td>{{$death->death_doctor_name->doctor_name}}</td>
                                <td>{{$death->relation}}</td>
                                <td>{{$death->relative_phone}}</td>
                                <td class="text-center">
                                  <div class="btn-group">
                                    <a href="{{ route('edit_death', $death->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>
                                    <a href="{{ route('death_profile', $death->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="fa fa-file-text-o"></i></button></a>
                                    <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$death->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                    <form id="delete-{{$death->id}}" method="post" action="{{route('death_destory',$death->id)}}" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                  </div>
                                </td>
                            </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                  <div class="tab-pane" id="btabs-static-discharge">
                    <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                      <thead>
                        <tr>
                          <th class="text-center"></th>
                          <th>Discharge ID</th>
                          <th>Discharge Date</th>
                          <th>Patient</th>
                          <th>Under (Dr.)</th>
                          <th>Relative</th>
                          <th>Relative Phone</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php($i=1)
                        @foreach ($discharge as $discharge)
                            <tr>
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td>DC-{{$discharge->id}}</td>
                                <td>{{$discharge->discharge_date}}</td>
                                <td>{{$discharge->name}}</td>
                                <td>{{$discharge->discharge_doctor_name->doctor_name}}</td>
                                <td>{{$discharge->relation}}</td>
                                <td>{{$discharge->relative_phone}}</td>
                                <td class="text-center">
                                  <div class="btn-group">
                                    <a href="{{ route('edit_discharge', $discharge->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>
                                    <a href="{{ route('discharge_profile', $discharge->id )}}"><button class="btn btn-xs btn-default" title="Edit"><i class="fa fa-file-text-o"></i></button></a>
                                    <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$discharge->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                    <form id="delete-{{$discharge->id}}" method="post" action="{{route('discharge_destory',$discharge->id)}}" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                  </div>
                                </td>
                            </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="app-ui-mask-modal"></div>
            @jquery
            @toastr_js
            @toastr_render
            
            <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
            <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
            <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
            <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
            <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
            <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
            <script src="{{ asset('assets/js/app.js') }}"></script>
            <script src="{{ asset('assets/js/app-custom.js') }}"></script>
            <script src="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
            <script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>
            <script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>

            <!-- Page JS Code -->
            <script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
            <!-- Page JS Code -->
            <script>
              $(function() {
                // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
                App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
              });
            </script>

</body>

</html>
