<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Maa Hospital || New Room</title>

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
    <link rel="stylesheet"
          href="{{ asset('assets/js/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}"/>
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
                        <span class="navbar-page-title">Create Room</span>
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
                                <h4>#Create New Room.....</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{route('room')}}"><i class="fa fa-list"></i>&nbsp;&nbsp;All List</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <form class="form-horizontal" action="{{ route('store_room')}}" method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Room No:</label>
                                        <div class="col-md-8">
                                            <input name="room_no" required type="text" class="form-control" id="room_no"
                                                   placeholder="Room xx">
                              
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="edepartment_id">Select
                                            Department</label>
                                        <div class="col-md-8">
                                            <select class="js-select2 form-control" name="department_id"
                                                    style="width: 100%;" required>
                                                <option value="">Select one...</option>
                                                @foreach($departments as $departments)
                                                    <option
                                                        value="{{$departments->id}}">{{ $departments->department_name }}</option>
                                                @endforeach
                                            </select>
                              
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                               for="example-daterange1">Description</label>
                                        <div class="col-md-8">
                                            <textarea name="description" class="form-control" placeholder="Description"
                                                      rows="7"></textarea>
                             
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">Status</label>
                                        <div class="col-md-8">
                                            <div class="form-check">
                                                <label class="radio-inline"><input type="radio" name="room_status"
                                                                                   value="Active" checked>Active</label>
                                                <label class="radio-inline"><input type="radio" name="room_status"
                                                                                   value="Inactive">Inactive</label>
                                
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
