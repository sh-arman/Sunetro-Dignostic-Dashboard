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

                <div class="card-block tab-content">
                  <div class="tab-pane active" id="btabs-static-home">
                    <div class="h4" style="text-align: center">
                      <label>Birth Certificate</label>
                    </div>
                    <hr>
                    <form class="form-horizontal" action="{{ route('update_born', $born->id )}}" method="post" >
                        @csrf
                      <div class="form-group">
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="id">Newborn ID:</label>
                            <input class="form-control" type="text" id="id" name="id" value="{{$born->id}}" disabled />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="name">Name:</label>
                            <input class="form-control" type="text" id="name" name="name" value="{{$born->name}}" placeholder="Abdullah" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="gender">Gender:</label>
                            <select class="form-control" name="gender">
                              <option value="">Select One..</option>
                              <option value="Male" {{($born->gender === 'Male') ? 'Selected' : ''}}>Male</option>
                              <option value="Female"  {{($born->gender === 'Female') ? 'Selected' : ''}}>Female</option>
                              <option value="Other"  {{($born->gender === 'Other') ? 'Selected' : ''}}>Other</option>
                            </select>
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-phone-input">Mother Patient ID:</label>
                            <input class="form-control" type="text" id="mother_patient_id" name="mother_patient_id" value="{{$born->mother_patient_id}}" placeholder="#54345" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Birth Of Date:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="birth_date" value="{{$born->birth_date}}" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Birth Of Time:</label>
                            <input class="js-timepicker form-control" type="time" name="birth_time" value="{{$born->birth_time}}">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Mother Name:</label>
                            <input class="form-control" type="text" id="m_name" name="m_name" value="{{$born->m_name}}" placeholder="Mother name here" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Mother NID:</label>
                            <input class="form-control" type="text" id="m_nid" name="m_nid" value="{{$born->m_nid}}" placeholder="Mother NID" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Nationality:</label>
                            <input class="form-control" type="text" id="m_nationality" name="m_nationality" value="{{$born->m_nationality}}" placeholder="Mother Nationality" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Religion:</label>
                            <input class="form-control" type="text" id="m_religion" name="m_religion" value="{{$born->m_religion}}" placeholder="Mother Religion" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Father Name:</label>
                            <input class="form-control" type="text" id="f_name" name="f_name" value="{{$born->f_name}}" placeholder="Father name here" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Father NID:</label>
                            <input class="form-control" type="text" id="f_nid" name="f_nid"  value="{{$born->f_nid}}" placeholder="Father NID" />
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Nationality:</label>
                            <input class="form-control" type="text" id="f_nationality" name="f_nationality" value="{{$born->f_nationality}}" placeholder="Father Nationality" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Religion:</label>
                            <input class="form-control" type="text" id="f_religion" name="f_religion" value="{{$born->f_religion}}" placeholder="Father Religion" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Certificate Issue Date:</label>
                            <input class="form-control" type="date" id="example-datepicker2" name="c_date" value="{{$born->c_date}}" data-date-format="dd/mm/yy" placeholder="dd/mm/yy">
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="example-input-normal">Baby Weight:</label>
                            <input class="form-control" type="text" id="example-datepicker2" name="weight" value="{{$born->weight}}"  placeholder="baby weight">
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-6 col-xs-6">
                            <label for="biography">Present Address:</label>
                            <textarea name="pre_address" class="form-control" placeholder="Write Newborn Present Address......" rows="3"> {{$born->pre_address}}</textarea>
                          </div>

                          <div class="col-md-6 col-xs-6">
                            <label for="address">Permanent Address:</label>
                            <textarea name="per_address" class="form-control" placeholder="Write Newborn Permanent Address......" rows="3">{{$born->per_address}}</textarea>
                          </div>
                        </div>
                        {{-- <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Village:</label>
                            <input class="form-control" type="text" id="pre_village" value="{{$born->pre_village}}" name="pre_village" placeholder="village" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">P.O:</label>
                            <input class="form-control" type="text" id="pre_p_o" value="{{$born->pre_p_o}}" name="pre_p_o" placeholder="p.o" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Upazila:</label>
                            <input class="form-control" type="text" id="pre_upazila" value="{{$born->pre_upazila}}" name="pre_upazila" placeholder="upazila" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">District:</label>
                            <input class="form-control" type="text" id="pre_district" value="{{$born->pre_district}}" name="pre_district" placeholder="pre_district" />
                          </div>
                        </div> --}}
                        {{-- <div class="row">
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">Village:</label>
                            <input class="form-control" type="text" id="per_village" value="{{$born->per_village}}" name="per_village" placeholder="village" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="specialist">P.O:</label>
                            <input class="form-control" type="text" id="per_p_o" value="{{$born->per_p_o}}" name="per_p_o" placeholder="p.o" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">Upazila:</label>
                            <input class="form-control" type="text" id="per_upazila" value="{{$born->per_upazila}}" name="per_upazila" placeholder="upazila" />
                          </div>
                          <div class="col-md-3 col-xs-6">
                            <label for="designation">District:</label>
                            <input class="form-control" type="text" id="per_district" value="{{$born->per_district}}" name="per_district" placeholder="pre_district" />
                          </div>
                        </div> --}}
                      </div>
                      <div class="form-group">
                        <div class="col-sm-10">
                          <button class="btn btn-app-cyan navbar-right" type="submit">Update</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>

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
