<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Maa Hospital || Role Setup</title>

  <meta name="description" content="Druglix - Pharmacy Management System" />
  <meta name="author" content="techlozi" />
  <meta name="robots" content="noindex, nofollow" />

  <!-- Favicons -->
  <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />

  <!-- Google fonts -->
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/dropzonejs/dropzone.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.css') }}" />
  <!-- AppUI CSS stylesheets -->
  <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}" />
  <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}" />
  <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}" />
  <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}" />
  <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}" />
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
              <span class="navbar-page-title">setup Role</span>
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
              <div class="card">
                <div class="card-header">
                  <h4>#User list</h4>
                  <ul class="card-actions">
                    <li>
                      <a href="{{route('create_users')}}"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Add New</a>
                    </li>
                  </ul>
                </div>
                <div class="card-block">
                  <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                    <thead>
                      <tr>
                        <th class="text-center"></th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @php($i=1)
                        @foreach ($users as $users)
                            <tr>
                                <td class="text-center">{{$i++}}</td>
                                <td class="font-400" style="width:20%">{{$users->name}}</td>
                                <td style="width:20%">{{$users->email}}</td>
                                <td>{{$users->password}}</td>
                                <td>
                                    @if($users->users_type =='1')         
                                    <span class="label m-r-xs" style=" background-color: green;">Superadmin</span>   
                                    @elseif($users->users_type =='2')         
                                    <span class="label m-r-xs" style=" background-color: blue;">Doctor</span>   
                                    @elseif($users->users_type =='3')  
                                        <span class="label m-r-xs" style=" background-color: red;">Receptionist</span>   
                                    @endif
                                <td>
                                    @if($users->status =='Active')         
                                        <span class="label m-r-xs" style=" background-color: green;">{{ $users->status }}</span>     
                                    @else
                                        <span class="label m-r-xs" style=" background-color: red;">{{ $users->status }}</span>   
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('edit_users', $users->id)}}"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>
                                        <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$users->id}}').submit();" class="btn btn-xs btn-default" type="button" data-toggle="tooltip" title="Remove"><i class="ion-close"></i></a>
                                        <form id="delete-{{$users->id}}" method="post" action="{{route('delete_users',$users->id)}}" style="display: none;">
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
                <!-- .card-block -->
              </div>
            </div>
          </div>
        </div>
    </div>
    <!-- End Page Content -->
    </main>

    </div>
    <!-- .app-layout-container -->
  </div>
  <!-- .app-layout-canvas -->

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
  <script src="{{ asset('assets/js/plugins/bootstrap-colorpicker/bootstrap-colorpicker.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/masked-inputs/jquery.maskedinput.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/dropzonejs/dropzone.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.js') }}"></script>

  <!-- Page JS Code -->
  <script>
    $(function() {
      // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
      App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });
  </script>
  <script>
    $(function() {
      // Init page helpers (Table Tools helper)
      App.initHelpers('table-tools');
    });
  </script>

</body>

</html>
