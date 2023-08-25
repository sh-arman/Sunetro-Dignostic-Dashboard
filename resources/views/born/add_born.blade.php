<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

  <!-- Document title -->
  <title>Sunetro Dignostic Centre|| Certificate</title>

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
                    <div class="h4" style="text-align: center">
                      <label>Birth Certificate</label>
                    </div>
                    <hr>
                    <form class="form-horizontal" action="{{route('store_born')}}" method="post" >
                        @csrf
                      <div class="form-group">
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="id">Newborn ID:</label>
                            <input class="form-control" type="text" id="id" name="id" value="BC-{{$next_id}}" disabled />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="name">Name:</label>
                            <input class="form-control" type="text" required id="name" name="name" placeholder="Abdullah" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="gender">Gender:</label>
                            <select class="form-control" name="gender">
                              <option value="">Select One..</option>
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                              <option value="Other">Other</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-phone-input">Mother Patient ID:</label>
                            <input class="form-control" type="text" id="mother_patient_id" name="mother_patient_id" placeholder="#54345" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Birth Of Date:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="birth_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Birth Of Time:</label>
                            <input class="js-timepicker form-control" type="time" name="birth_time">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Mother Name:</label>
                            <input class="form-control" type="text" id="m_name" name="m_name" placeholder="Mother name here" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Mother NID:</label>
                            <input class="form-control" type="text" id="m_nid" name="m_nid" placeholder="Mother NID" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Nationality:</label>
                            <input class="form-control" type="text" id="m_nationality" name="m_nationality" placeholder="Mother Nationality" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Religion:</label>
                            <input class="form-control" type="text" id="m_religion" name="m_religion" placeholder="Mother Religion" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Father Name:</label>
                            <input class="form-control" type="text" id="f_name" name="f_name" placeholder="Father name here" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Father NID:</label>
                            <input class="form-control" type="text" id="f_nid" name="f_nid" placeholder="Father NID" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Nationality:</label>
                            <input class="form-control" type="text" id="f_nationality" name="f_nationality" placeholder="Father Nationality" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Religion:</label>
                            <input class="form-control" type="text" id="f_religion" name="f_religion" placeholder="Father Religion" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Certificate Issue Date:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="c_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Baby Weight:</label>
                            <input class="form-control" type="text" id="example-datepicker2" name="weight"  placeholder="baby weight">
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-6 col-xs-6">
                            <label for="biography">Present Address:</label>
                            <textarea name="pre_address" class="form-control" placeholder="Write Newborn Present Address......" rows="3"></textarea>
                          </div>

                          <div class="col-md-6 col-xs-6">
                            <label for="address">Permanent Address:</label>
                            <textarea name="per_address" class="form-control" placeholder="Write Newborn Permanent Address......" rows="3"></textarea>
                          </div>
                        </div>
                        {{-- <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Village:</label>
                            <input class="form-control" type="text" id="pre_village" name="pre_village" placeholder="village" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">P.O:</label>
                            <input class="form-control" type="text" id="pre_p_o" name="pre_p_o" placeholder="p.o" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Upazila:</label>
                            <input class="form-control" type="text" id="pre_upazila" name="pre_upazila" placeholder="upazila" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">District:</label>
                            <input class="form-control" type="text" id="pre_district" name="pre_district" placeholder="pre_district" />
                          </div>
                        </div> --}}
                        {{-- <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Village:</label>
                            <input class="form-control" type="text" id="per_village" name="per_village" placeholder="village" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">P.O:</label>
                            <input class="form-control" type="text" id="per_p_o" name="per_p_o" placeholder="p.o" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Upazila:</label>
                            <input class="form-control" type="text" id="per_upazila" name="per_upazila" placeholder="upazila" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">District:</label>
                            <input class="form-control" type="text" id="per_district" name="per_district" placeholder="pre_district" />
                          </div>
                        </div> --}}
                      </div>
                      <div class="form-group">
                        <div class="col-sm-10">
                          <button class="btn btn-app-cyan navbar-right" type="submit">Create</button>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane" id="btabs-static-profile">
                    <form class="form-horizontal m-t-sm" action="{{route('death_store')}}" method="post">
                      @csrf
                      <div class="form-group row">
                        <div class="h4" style="text-align: center">
                          <label>Death Certificate</label>
                        </div>
                        <hr>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="id">Death Record ID:</label>
                            <input class="form-control" type="text" id="id" value="DC-{{$death_id}}" name="id" placeholder="ID" disabled />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="name">Name:</label>
                            <input class="form-control" required type="text" id="name" name="name" placeholder="Full Name" />
                          </div>

                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Gender:</label>
                            <select class="form-control" name="gender">
                              <option value="">Select One..</option>
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                              <option value="Other">Other</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of brith:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="birth_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="address">Address:</label>
                            <textarea name="address" class="form-control" placeholder=" Address" rows="2"></textarea>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Nationality:</label>
                            <input class="form-control" type="text" id="nationality" name="nationality" placeholder="nationality" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Religion:</label>
                            <select class="form-control" name="religion">
                              <option value="">Select One..</option>
                              <option value="muslim">Muslim</option>
                              <option value="hindu">Hindu</option>
                              <option value="buddha">Buddha</option>
                              <option value="Other">Other</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of Admission:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Admission under (Dr.):</label>
                            <select class="form-control" name="doctor_id">
                              <option value="">Select One..</option>
                              @foreach($doctor as $doctor)
                                <option value="{{$doctor->id}}" >{{ $doctor->doctor_name }}</option>
                            @endforeach
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Cabin no:</label>
                            <input class="form-control" type="text" id="cabin" name="cabin_no" placeholder="Cabin" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Bed no:</label>
                            <input class="form-control" type="text" id="bed" name="bed_no" placeholder="Bed" />
                          </div>
                        </div>
                        <hr>
                        <div class="form-group">
                          <div class="col-md-4 col-xs-6">
                            <label for="example-input-normal">Date of death:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="death_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-4 col-xs-6">
                            <label for="time">Time of death</label>
                            <input class="form-control" type="time" id="time" name="death_time" placeholder="Time of death" />
                          </div>
                        </div>
                        <div class="form-group">

                          <div class="col-md-6 col-xs-6">
                            <label for="death">Cause of Death:</label>
                            <textarea name="cause" class="form-control" placeholder="Cause of death" rows="3"></textarea>
                          </div>
                          <div class="col-md-6 col-xs-6">
                            <label for="address">Place Of Death:</label>
                            <textarea name="place" class="form-control" placeholder=" Address" rows="3"></textarea>
                          </div>
                        </div><br>
                        <h5>Deathbody Handover Information</h5>
                        <hr>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Death Body Taken by:</label>
                            <input class="form-control" type="text" id="relative_phn" name="death_body_taken" placeholder="Aman ullah" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Relation:</label>
                            <select class="form-control" name="relation">
                              <option value="">Select One..</option>
                              <option value="father">Father</option>
                              <option value="mother">mother</option>
                              <option value="sister">sister</option>
                              <option value="brother">brother</option>
                              <option value="uncle">uncle</option>
                              <option value="aunty">aunty</option>
                              <option value="wife">wife</option>
                              <option value="husband">husband</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Relative's Phone:</label>
                            <input class="form-control" type="text" id="relative_phn" name="relative_phone" placeholder="+8801748402485" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_address">Relative's Address:</label>
                            <input class="form-control" type="text" id="relative_address" name="relative_address" placeholder="Address" />
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_nid">Relative's NID:</label>
                            <input class="form-control" type="text" id="relative_nid" name="relative_nid" placeholder="NID/Passposrt" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Issue Date:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="issue_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-sm-10">
                           <button class="btn btn-app-cyan navbar-right" type="submit">Create</button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                  <div class="tab-pane" id="btabs-static-discharge">
                    <form class="form-horizontal m-t-sm" action="{{ route('discharge_store')}}" method="post" >
                      @csrf
                      <div class="form-group row">
                        <div class="h4" style="text-align: center">
                          <label>Discharge Certificate</label>
                        </div>
                        <hr>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="id">Patient ID:</label>
                            <input class="form-control" type="text" id="p_id" name="p_id" placeholder="ID" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="name">Name:</label>
                            <input class="form-control" type="text" id="name" name="name" placeholder="Full Name" required />
                          </div>

                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Gender:</label>
                            <select class="form-control" name="gender" required>
                              <option value="">Select One..</option>
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                              <option value="Other">Other</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Age:</label>
                            <input class="form-control" type="text" name="age" placeholder="year">
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Guardian:</label>
                            <input class="form-control" type="text" id="relative_phn" name="g_name" placeholder="Aman ullah" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Relation:</label>
                            <select class="form-control" name="relation">
                              <option value="">Select One..</option>
                              <option value="father">Father</option>
                              <option value="mother">mother</option>
                              <option value="father">Father</option>
                              <option value="sister">sister</option>
                              <option value="brother">brother</option>
                              <option value="uncle">uncle</option>
                              <option value="aunty">aunty</option>
                              <option value="wife">wife</option>
                              <option value="husband">husband</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_phn">Phone:</label>
                            <input class="form-control" type="text" id="relative_phn" name="phone" required placeholder="+8801748402485" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="relative_address">Address:</label>
                            <input class="form-control" type="text" id="relative_address" name="address" placeholder="Address" />
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of Admission:</label>
                            <input class=" form-control" type="date" id="example-datepicker2" name="addmission_date" required data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Time:</label>
                            <input class="form-control" type="time" id="bed" name="addmission_time" placeholder="time" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Admission under (Dr.):</label>
                            <select class="form-control" name="doctor_id" required>
                              <option value="">Select One..</option>
                              @foreach($doctor1 as $doctor1)
                                <option value="{{$doctor1->id}}" >{{ $doctor1->doctor_name }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Cabin/Bed no:</label>
                            <input class="form-control" type="text" id="cabin" name="cabin_no" placeholder="Cabin" />
                          </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Date of Discharge:</label>
                            <input class="form-control" type="date" id="example-datepicker2" required name="discharge_date" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="nationality">Time:</label>
                            <input class="form-control" type="time" name="discharge_time" placeholder="time" />
                          </div>
                          <div class="col-md-6 col-xs-6">
                            <label for="nationality">Diagnosis:</label>
                            <input class="form-control" type="text" name="diagnosis" placeholder="diagnosis" />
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
