<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Assign Doctor</title>

    <meta name="description" content="Druglix - Pharmacy Management System"/>
    <meta name="author" content="techlozi"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}"/>
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/dropzonejs/dropzone.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/jquery-tags-input/jquery.tagsinput.min.css') }}"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}"/>
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}"/>
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}"/>
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}"/>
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
                        <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout"
                                data-action="sidebar_toggle">
                            <span class="sr-only">Toggle drawer</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <span class="navbar-page-title">Assign Doctor Schedule</span>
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
                    <div class="col-sm-10">
                        <!-- Select2 (Default forms) -->
                        <div class="card">
                            <div class="card-header">
                                <h4>#Assign Schedule</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{ route("AssignDoctorSchedule.index") }}"><i class="fa fa-list"></i>&nbsp;&nbsp;Schedule List</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <form class="form-horizontal" action="{{ route("AssignDoctorSchedule.store") }}"
                                      method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-select2">Select
                                            Doctor</label>
                                        <div class="col-md-8">
                                            <select class="js-select2 form-control" name="doctor_id"
                                                    style="width: 100%;" data-placeholder="Choose one..">
                                                <option></option>
                                                @if(!empty($doctor))
                                                    @foreach($doctor as $row)
                                                        <option value="{{ $row->id }}">{{ $row->doctor_name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-select2-multiple">Select
                                            Schedule Day</label>
                                        <div class="col-md-8">
                                            <select class="js-select2 form-control" name="doctor_schedule[]"
                                                    style="width: 100%;" data-placeholder="Choose schedule date.."
                                                    multiple>
                                                <option value=""></option>
                                                <option value="Saturday">Saturday</option>
                                                <option value="Sunday">Sunday</option>
                                                <option value="Monday">Monday</option>
                                                <option value="Tuesday">Tuesday</option>
                                                <option value="Wednesday">Wednesday</option>
                                                <option value="Thursday">Thursday</option>
                                                <option value="Friday">Friday</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-daterange1">Date For</label>
                                        <div class="col-md-8">
                                            <div class="input-group" data-date-format="yyyy-mm-dd">
                                                <input class="form-control" type="date" id="example-daterange1"
                                                       name="from_date" placeholder="From">
                                                <span class="input-group-addon"><i class="ion-chevron-right"></i></span>
                                                <input class="form-control" type="date" id="example-daterange2"
                                                       name="to_date" placeholder="To">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-daterange1">Available
                                            Time</label>
                                        <div class="col-md-8">
                                            <div class="input-timerange input-group">
                                                <input class="form-control" type="time" name="from_time"
                                                       placeholder="From">
                                                <span class="input-group-addon"><i class="ion-chevron-right"></i></span>
                                                <input class="form-control" type="time" name="to_time" placeholder="To">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="example-select2-multiple">Select
                                            Room</label>
                                        <div class="col-md-8">
                                            <select class="js-select2 form-control" name="room[]"
                                                    style="width: 100%;" data-placeholder="Choose schedule date.."
                                                    multiple required>
                                                <option></option>
                                                @if(!empty($room))
                                                    @foreach($room as $row)
                                                        <option value="{{ $row->room_no }}">{{ $row->room_no }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Status</label>
                                        <div class="col-md-8">
                                            <div class="form-check">
                                                <label class="radio-inline"><input type="radio" name="status" value="Active"
                                                                                   checked>Active</label>
                                                <label class="radio-inline"><input type="radio" name="status" value="Inactive">Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group m-b-0">
                                        <div class="col-md-4 col-md-offset-8">
                                            <button class="btn btn-app" type="submit">Submit</button>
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
    $(function () {
        // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
        App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
    });
</script>

</body>

</html>
