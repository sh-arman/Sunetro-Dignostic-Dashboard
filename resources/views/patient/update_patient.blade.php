<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Sunetro Dignostic Centre|| Patient Registration</title>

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
              <span class="navbar-page-title">Patient Registration</span>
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
          <div class="col-md-12">
            <div class="row">
              <!-- Select2 (Default forms) -->
              <div class="card">
                <div class="card-header">
                  <h4>#Edit Patient Info..</h4>
                  <ul class="card-actions">
                    <li>
                      <a href="{{route('patient')}}"><i class="fa fa-list"></i>&nbsp;&nbsp;Pateint List</a>
                    </li>
                  </ul>
                </div>
                <div class="card-block">
                    <form class="form-horizontal" action="{{ route('update_patient', $patients->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                      <div class="form-group">
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="firstname">Patient Name:</label>
                            <input class="form-control" type="text" id="firstname" value="{{$patients->patient_name}}" name="patient_name" placeholder="First Name" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="phone">Phone No:</label>
                            <input class="form-control" type="text" id="phone" value="{{$patients->phone}}" name="phone" placeholder="+8801700000000" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Gender:</label>
                            <select class="form-control" name="gender">
                              <option value="">Select One..</option>
                              <option value="Male" {{($patients->gender === 'Male') ? 'Selected' : ''}}>Male</option>
                              <option value="Female" {{($patients->gender === 'Female') ? 'Selected' : ''}}>Female</option>
                              <option value="Other" {{($patients->gender === 'Other') ? 'Selected' : ''}}>Other</option>
                          </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Birth Of Date:</label>
                            <input class="form-control" type="date" value="{{$patients->date_of_birth}}" id="example-datepicker2" name="date_of_birth" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-4 col-xs-6">
                            <label for="email">Email:</label>
                            <input class="form-control" type="text" value="{{$patients->email}}" id="email" name="email" placeholder="Email" />
                          </div>
                          <div class="col-md-4 col-xs-6">
                            <label for="nid">NID:</label>
                            <input class="form-control" type="text" value="{{$patients->nid}}" id="nid" name="nid" placeholder="NID" />
                          </div>
                          <div class="col-md-4 col-xs-6">
                            <label for="example-input-normal">Blood Group:</label>
                            <select class="form-control" name="blood_group">
                              <option value="">Select One..</option>
                              <option value="A+" {{($patients->blood_group === 'A+') ? 'Selected' : ''}}>A+</option>
                              <option value="AB+" {{($patients->blood_group === 'AB+') ? 'Selected' : ''}}>AB+</option>
                              <option value="B+" {{($patients->blood_group === 'B+') ? 'Selected' : ''}}>B+</option>
                              <option value="O+" {{($patients->blood_group === 'O+') ? 'Selected' : ''}}>O+</option>
                              <option value="A-" {{($patients->blood_group === 'A-') ? 'Selected' : ''}}>A-</option>
                              <option value="AB-" {{($patients->blood_group === 'AB-') ? 'Selected' : ''}}>AB-</option>
                              <option value="B-" {{($patients->blood_group === 'B-') ? 'Selected' : ''}}>B-</option>
                              <option value="O-" {{($patients->blood_group === 'O-') ? 'Selected' : ''}}>O-</option>
                          </select>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-8 col-xs-6">
                            <label for="example-input-normal">Address:</label>
                            <textarea name="address" class="form-control" placeholder="Patient Address" rows="2">{{$patients->address}}</textarea>
                          </div>
                          <div class="col-md-4 col-xs-6">
                            <label for="picture">Picture:</label>
                            <input type="file" id="example-file-input" name="picture">
                          </div>
                        </div>
                        <h5>Guardian info</h5><hr>
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="name"> Guardian Name:</label>
                            <input class="form-control" type="text" value="{{$patients->guardian_name}}" id="name" name="guardian_name" placeholder="Guardian Name" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Relationship:</label>
                            <select class="form-control" name="g_relation">
                              <option value="">Select relationsip...</option>
                              <option value="father" {{($patients->g_relation === 'father') ? 'Selected' : ''}}>Father</option>
                              <option value="mother" {{($patients->g_relation === 'mother') ? 'Selected' : ''}}>Mother</option>
                              <option value="sister" {{($patients->g_relation === 'sister') ? 'Selected' : ''}}>Sister</option>
                              <option value="brother" {{($patients->g_relation === 'brother') ? 'Selected' : ''}}>Brother</option>
                              <option value="aunty" {{($patients->g_relation === 'aunty') ? 'Selected' : ''}}>Aunty</option>
                              <option value="uncle" {{($patients->g_relation === 'uncle') ? 'Selected' : ''}}>Uncle</option>
                              <option value="husband" {{($patients->g_relation === 'husband') ? 'Selected' : ''}}>Husband</option>
                              <option value="wife" {{($patients->g_relation === 'wife') ? 'Selected' : ''}}>Wife</option>
                              <option value="friend" {{($patients->g_relation === 'friend') ? 'Selected' : ''}}>Friend</option>
                              <option value="other" {{($patients->g_relation === 'other') ? 'Selected' : ''}}>Others</option>
                          </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="phone">Phone No:</label>
                            <input class="form-control" type="text" id="phone" name="g_phone" value="{{$patients->g_phone}}" placeholder="+8801700000000" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nid">NID/Pass:</label>
                            <input class="form-control" type="text" id="nid" value="{{$patients->g_nid}}" name="g_nid" placeholder="NID/Pass" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-6 col-xs-6">
                            <label for="example-input-normal">Present address:</label>
                            <textarea name="pre_address" class="form-control" placeholder="Present address " rows="2">{{$patients->pre_address}}</textarea>
                          </div>
                          <div class="col-md-6 col-xs-6">
                            <label for="example-input-normal">Permanent address:</label>
                            <textarea name="per_address" class="form-control" placeholder="Permanent address" rows="2">{{$patients->per_address}}</textarea>
                          </div>
                        </div>
                      </div>
                      <div class="form-group m-b-0">
                        <div class="col-sm-8">
                          <button class="btn btn-app blue navbar-right" type="submit">Update</button>
                        </div>
                      </div>
                    </form>
                </div>
                <!-- .card-block -->
              </div>
              <!-- .card -->
              <!-- End Select2 (Default forms) -->
            </div>
          </div>
        </div>
        <!-- .container-fluid -->
        <!-- End Page Content -->

      </main>

    </div>
    <!-- .app-layout-container -->
  </div>
  <!-- .app-layout-canvas -->

  <div class="app-ui-mask-modal"></div>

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

</body>

</html>
