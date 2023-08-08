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
                  <div class="h4" style="text-align: center">
                    <label>Edit Death Info</label>
                  </div>
                  <hr>
                  <form class="form-horizontal m-t-sm" action="{{ route('update_death', $death->id )}}" method="post">
                    @csrf
                  <div class="form-group row">
                    <div class="form-group">
                      <div class="col-md-3 col-xs-6">
                        <label for="id">Death Record ID:</label>
                        <input class="form-control" type="text" id="id" value="{{$death->id}}" name="id" placeholder="ID" disabled />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="name">Name:</label>
                        <input class="form-control" type="text" id="name" value="{{$death->name}}" name="name" placeholder="Full Name" />
                      </div>

                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Gender:</label>
                        <select class="form-control" name="gender">
                          <option value="">Select One..</option>
                          <option value="Male" {{($death->gender === 'Male') ? 'Selected' : ''}}>Male</option>
                          <option value="Female" {{($death->gender === 'Female') ? 'Selected' : ''}}>Female</option>
                          <option value="Other" {{($death->gender === 'Other') ? 'Selected' : ''}}>Other</option>
                        </select>
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Date of brith:</label>
                        <input class="form-control" type="date" id="example-datepicker2" value="{{$death->birth_date}}" name="birth_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-md-3 col-xs-6">
                        <label for="address">Address:</label>
                        <textarea name="address" class="form-control" placeholder=" Address" rows="2">{{$death->address}}</textarea>
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="nationality">Nationality:</label>
                        <input class="form-control" type="text" id="nationality" value="{{$death->nationality}}" name="nationality" placeholder="nationality" />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Religion:</label>
                        <select class="form-control" name="religion">
                          <option value="">Select One..</option>
                          <option value="muslim"  {{($death->religion === 'muslim') ? 'Selected' : ''}}>Muslim</option>
                          <option value="hindu" {{($death->religion === 'hindu') ? 'Selected' : ''}}>Hindu</option>
                          <option value="buddha" {{($death->religion === 'buddha') ? 'Selected' : ''}}>Buddha</option>
                          <option value="Other" {{($death->religion === 'Other') ? 'Selected' : ''}}>Other</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Date of Admission:</label>
                        <input class="form-control" type="date" id="example-datepicker2" value="{{$death->date}}" name="date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Admission under (Dr.):</label>
                        <select class="form-control" name="doctor_id">
                          <option value="">Select One..</option>
                            @foreach($doctor as $doctor)
                                <option value="{{$doctor->id}}" {{ $doctor->id == $death->doctor_id ? 'selected': '' }} >{{ $doctor->doctor_name }}</option>
                            @endforeach
                        </select>
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="nationality">Cabin no:</label>
                        <input class="form-control" type="text" id="cabin" value="{{$death->cabin_no}}" name="cabin_no" placeholder="Cabin" />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="nationality">Bed no:</label>
                        <input class="form-control" type="text" value="{{$death->bed_no}}" id="bed" name="bed_no" placeholder="Bed" />
                      </div>
                    </div>
                    <hr>
                    <div class="form-group">
                      <div class="col-md-4 col-xs-6">
                        <label for="example-input-normal">Date of death:</label>
                        <input class="form-control" type="date" id="example-datepicker2" value="{{$death->death_date}}" name="death_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                      </div>
                      <div class="col-md-4 col-xs-6">
                        <label for="time">Time of death</label>
                        <input class="form-control" type="time" id="time" value="{{$death->death_time}}" name="death_time" placeholder="Time of death" />
                      </div>
                    </div>
                    <div class="form-group">

                      <div class="col-md-6 col-xs-6">
                        <label for="death">Cause of Death:</label>
                        <textarea name="cause" class="form-control"  placeholder="Cause of death" rows="3">{{$death->cause}}</textarea>
                      </div>
                      <div class="col-md-6 col-xs-6">
                        <label for="address">Place Of Death:</label>
                        <textarea name="place" class="form-control" placeholder=" Address" rows="3">{{$death->address}}</textarea>
                      </div>
                    </div><br>
                    <h5>Deathbody Handover Information</h5>
                    <hr>
                    <div class="form-group">
                      <div class="col-md-3 col-xs-6">
                        <label for="relative_phn">Death Body Taken by:</label>
                        <input class="form-control" type="text" id="relative_phn" value="{{$death->death_body_taken}}" name="death_body_taken" placeholder="Aman ullah" />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Relation:</label>
                        <select class="form-control" name="relation">
                          <option value="">Select One..</option>
                          <option value="father"  {{($death->relation === 'father') ? 'Selected' : ''}}>Father</option>
                          <option value="mother" {{($death->relation === 'mother') ? 'Selected' : ''}}>mother</option>
                          <option value="sister" {{($death->relation === 'sister') ? 'Selected' : ''}}>sister</option>
                          <option value="brother" {{($death->relation === 'brother') ? 'Selected' : ''}}>brother</option>
                          <option value="uncle" {{($death->relation === 'uncle') ? 'Selected' : ''}}>uncle</option>
                          <option value="aunty" {{($death->relation === 'aunty') ? 'Selected' : ''}}>aunty</option>
                          <option value="wife" {{($death->relation === 'wife') ? 'Selected' : ''}}>wife</option>
                          <option value="husband" {{($death->relation === 'husband') ? 'Selected' : ''}}>husband</option>
                        </select>
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="relative_phn">Relative's Phone:</label>
                        <input class="form-control" type="text" id="relative_phn" value="{{$death->relative_phone}}" name="relative_phone" placeholder="+8801748402485" />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="relative_address">Relative's Address:</label>
                        <input class="form-control" type="text" id="relative_address" value="{{$death->relative_address}}" name="relative_address" placeholder="Address" />
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-md-3 col-xs-6">
                        <label for="relative_nid">Relative's NID:</label>
                        <input class="form-control" type="text" id="relative_nid" value="{{$death->relative_nid}}" name="relative_nid" placeholder="NID/Passposrt" />
                      </div>
                      <div class="col-md-3 col-xs-6">
                        <label for="example-input-normal">Issue Date:</label>
                        <input class="form-control" type="date"  value="{{$death->issue_date}}" id="example-datepicker2" name="issue_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                      </div>
                    </div>
                    <div class="form-group">
                      <div class="col-sm-10">
                       <button class="btn btn-app-cyan navbar-right" type="submit">Update</button>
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
