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
                <div class="card-block tab-content">
                  <form class="form-horizontal m-t-sm" action="{{ route('update_discharge', $discharge->id )}}" method="post">
                    @csrf
                    <div class="form-group row">
                        <div class="h4" style="text-align: center">
                          <label>Edit Discharge Certificate</label>
                        </div>
                        <hr>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="id">Patient ID:</label>
                            <input class="form-control" type="text" id="p_id" value="{{$discharge->p_id}}" name="p_id" placeholder="ID" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="name">Name:</label>
                            <input class="form-control" type="text" id="name" value="{{$discharge->name}}" name="name" placeholder="Full Name" required />
                          </div>

                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Gender:</label>
                            <select class="form-control" name="gender" required>
                              <option value="">Select One..</option>
                              <option value="Male" {{($discharge->gender === 'Male') ? 'Selected' : ''}}>Male</option>
                              <option value="Female" {{($discharge->gender === 'Female') ? 'Selected' : ''}}>Female</option>
                              <option value="Other" {{($discharge->gender === 'Other') ? 'Selected' : ''}}>Other</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Age:</label>
                            <input class="form-control" type="text" value="{{$discharge->age}}" name="age" placeholder="year">
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Guardian:</label>
                            <input class="form-control" type="text" id="relative_phn" value="{{$discharge->g_name}}" name="g_name" placeholder="Aman ullah" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Relation:</label>
                            <select class="form-control" name="relation">
                                <option value="">Select One..</option>
                                <option value="father"  {{($discharge->relation === 'father') ? 'Selected' : ''}}>Father</option>
                                <option value="mother" {{($discharge->relation === 'mother') ? 'Selected' : ''}}>mother</option>
                                <option value="sister" {{($discharge->relation === 'sister') ? 'Selected' : ''}}>sister</option>
                                <option value="brother" {{($discharge->relation === 'brother') ? 'Selected' : ''}}>brother</option>
                                <option value="uncle" {{($discharge->relation === 'uncle') ? 'Selected' : ''}}>uncle</option>
                                <option value="aunty" {{($discharge->relation === 'aunty') ? 'Selected' : ''}}>aunty</option>
                                <option value="wife" {{($discharge->relation === 'wife') ? 'Selected' : ''}}>wife</option>
                                <option value="husband" {{($discharge->relation === 'husband') ? 'Selected' : ''}}>husband</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Phone:</label>
                            <input class="form-control" type="text" id="relative_phn" value="{{$discharge->phone}}" name="phone" required placeholder="+8801748402485" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_address">Address:</label>
                            <input class="form-control" type="text" id="relative_address" value="{{$discharge->address}}" name="address" placeholder="Address" />
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of Admission:</label>
                            <input class=" form-control" type="date" id="example-datepicker2" value="{{$discharge->addmission_date}}" name="addmission_date" required data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Time:</label>
                            <input class="form-control" type="time" id="bed" value="{{$discharge->addmission_time}}" name="addmission_time" placeholder="time" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Admission under (Dr.):</label>
                            <select class="form-control" name="doctor_id" required>
                              <option value="">Select One..</option>
                              @foreach($doctor as $doctor)
                                <option value="{{$doctor->id}}" {{ $doctor->id == $discharge->doctor_id ? 'selected': '' }} >{{ $doctor->doctor_name }}</option>
                            @endforeach
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Cabin/Bed no:</label>
                            <input class="form-control" type="text" id="cabin" value="{{$discharge->cabin_no}}" name="cabin_no" placeholder="Cabin" />
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of Discharge:</label>
                            <input class="form-control" type="date" id="example-datepicker2" required value="{{$discharge->discharge_date}}" name="discharge_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Time:</label>
                            <input class="form-control" type="time" name="discharge_time" value="{{$discharge->discharge_time}}" placeholder="time" />
                          </div>
                          <div class="col-md-6 col-xs-6">
                            <label for="nationality">Diagnosis:</label>
                            <input class="form-control" type="text" name="diagnosis" value="{{$discharge->diagnosis}}" placeholder="diagnosis" />
                          </div>
                        </div>
                        <hr>
                        <div class="form-group">
                          <div class="col-sm-10">
                            <button class="btn btn-app-cyan navbar-right" type="submit">Create</button>
                          </div>
                        </div>
                      </div>
                </form>
                </div>
              </div>
            </div>

            <div class="app-ui-mask-modal"></div>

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
