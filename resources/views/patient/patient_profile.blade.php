<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Patient Profile</title>

    <meta name="description" content="Druglix - Pharmacy Management System"/>
    <meta name="author" content="techlozi"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}"/>
    <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>

    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/bootstrap-datepicker/bootstrap-datepicker3.min.css') }}"/>
    <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}"/>
    <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}"/>
    <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}"/>
    <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}"/>
    <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/select2/select2-bootstrap.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.css') }}"/>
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
                        <span class="navbar-page-title">

                    Pateint Profile
                  </span>

                    </div>

                    <div class="collapse navbar-collapse" id="header-navbar-collapse">
                        <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                            <li>
                                <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i>
                                    <span>Print</span></a>
                            </li>
                        </ul>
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
                                    <a href="#btabs-static-id">Patient ID Card</a>
                                </li>
                                <li>
                                    <a href="#btabs-static-detail">Patient Detail</a>
                                </li>
                                <li>
                                    <a href="#btabs-static-appointment">Appointment</a>
                                </li>
                                <li>
                                    <a href="#btabs-static-document">Document</a>
                                </li>
                                <li class="pull-right">
                                    <a href="#btabs-static-settings" data-toggle="tooltip" title="Settings"><i
                                            class="ion-ios-gear-outline"></i></a>
                                </li>
                            </ul>
                            <div class="card-block tab-content">
                                <div class="tab-pane active" id="btabs-static-id">
                                    <div class="form-group row">
                                        <div class="card">
                                            <div class="card" style="width:30rem;">
                                                <div class="card-block clearfix">
                                                    <div class="text-center">
                                                        <h5>Pateint ID</h5>
                                                        <hr style="padding:2px; color: #9C9C9C;margin:2px;">
                                                    </div>
                                                    <div class="pull-right">
                                                        <img class="img" style="width: 150px; height:40px;"
                                                             src="data:image/png;base64,{{DNS1D::getBarcodePNG($patients->id, 'C39')}}"
                                                             alt="barcode"/>
                                                        <p><b>ID: P-{{ $patients->id }}</b></p><br>
                                                        <img class="img" style="width: 150px; height:40px;"
                                                             src="{{ asset('assets/img/photos/bill.png') }}"
                                                             alt="logo"/>
                                                    </div>
                                                    <div class="pull-left">
                                                        <p><small>
                                                                <b>Name: </b>{{$patients->patient_name}}<br>
                                                                <b>Phone: </b>{{$patients->phone}} <br>
                                                                <b>NID: </b>{{$patients->nid}} <br>
                                                                <b>Email: </b>{{$patients->email}}<br>
                                                                <b>Sex: </b>{{$patients->gender}} ||
                                                                <b>Age: </b>{{$patients->age()}} || <b>Blood
                                                                    Group: </b>{{$patients->blood_group}}<br>
                                                                <b>Address: </b>{{$patients->address}} <br>
                                                            </small>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="btabs-static-detail">
                                    <div class="form-group row">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="pull-left">Patient Details</h6>
                                                <ul class="card-actions">
                                                    <li>
                                                        <button type="button" onclick="App.initHelper( 'print-page' );">
                                                            <i class="ion-printer m-r-xs"></i> Print Card
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="card-block">
                                                <div class="row">
                                                    <div class="card-block clearfix">
                                                        <div class="pull-right">
                                                            <div class="text-center">
                                                                @if ($patients->picture)
                                                                    <img class="img-avatar"
                                                                         src="{{ asset('/image/' . $patients->picture)}}"
                                                                         alt=""><br><br>
                                                                @else
                                                                    <img class="img-avatar"
                                                                         src="{{ asset('assets/img/avatars/doc.jpg' )}}"
                                                                         alt=""><br><br>
                                                                @endif

                                                                <img
                                                                    src="data:image/png;base64,{{DNS1D::getBarcodePNG($patients->id, 'C39')}}"
                                                                    alt="barcode"/><br><br>

                                                                <p>Patient ID: P-{{ $patients->id }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="pull-left">
                                                            <p><small>
                                                                    <b>Name: </b>{{$patients->patient_name}}<br>
                                                                    <b>Phone: </b>{{$patients->phone}}<br>
                                                                    <b>Email: </b>{{$patients->email}}<br>
                                                                    <b>NID: </b>{{$patients->nid}} <br>
                                                                    <b>Sex: </b>{{$patients->gender}} ||
                                                                    <b>Age: </b>{{$patients->age()}} || <b>Blood
                                                                        Group: </b>{{$patients->blood_group}} <br>
                                                                    <b>Address: </b>{{$patients->address}} <br>
                                                                    <hr>
                                                                    <h6>Guardian info</h6>
                                                                    <b>Name: </b>{{$patients->guardian_name}}<br>
                                                                    <b>Phone: </b>{{$patients->g_phone}} <br>
                                                                    <b>Relationship: </b>{{$patients->g_relation}} <br>
                                                                    <b>NID: </b>{{$patients->g_nid}} <br>
                                                                    <b>Present Address: </b>{{$patients->pre_address}}
                                                                    <br>
                                                                    <b>Permanent Address: </b>{{$patients->per_address}}
                                                                </small>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- .card-block -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="btabs-static-appointment">
                                    <div class="card">
                                        <div class="card-block">
                                            <form class="form-horizontal m-t-sm"
                                                  action="base_forms_elements_modern.html" method="post"
                                                  onsubmit="return false;">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="panel panel-default thumbnail">
                                                            <div class="card-header">
                                                                <h4>Appointment List</h4>
                                                            </div>
                                                            <div class="card-block">
                                                                <table
                                                                    class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="text-center"></th>
                                                                        <th>Appointment ID</th>
                                                                        <th>Department</th>
                                                                        <th>Doctor's Name</th>
                                                                        <th>Appointment Date</th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    @php($i=1)
                                                                    @foreach ($appointment as $appointment)
                                                                        <tr>
                                                                            <td class="text-center">{{$i++}}</td>
                                                                            <td class="font-500">{{ date("Y",strtotime($appointment->created_at)) }}{{ date("m",strtotime($appointment->created_at)) }}{{ $appointment->id }} </td>
                                                                            <td> {{ isset($appointment ->department_details->department_name)? $appointment ->department_details->department_name:''  }} </td>
                                                                            <td>{{ isset($appointment ->doctor_details->doctor_name)? $appointment ->doctor_details->doctor_name:''  }}</td>
                                                                            <td>{{$appointment ->app_date }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="btabs-static-document">
                                    <div class="card">
                                        <div class="card-block">
                                            <form class="form-horizontal m-t-sm"
                                                  action="base_forms_elements_modern.html" method="post"
                                                  onsubmit="return false;">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="panel panel-default thumbnail">
                                                            <div class="card-header">
                                                                <h4>Document</h4>
                                                            </div>
                                                            <div class="card-block">
                                                                <h4>This Section will be applicable for next
                                                                    version</h4>
                                                            </div>
                                                            <!-- .card-block -->
                                                        </div>
                                                        <!-- .card -->
                                                        <!-- End Condensed Table -->
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
    <script src="{{ asset('assets/js/plugins/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>

    <!-- Page JS Code -->
    <script src="{{ asset('assets/js/pages/base_tables_datatables.js') }}"></script>
    <!-- Page JS Code -->
    <script>
        $(function () {
            // Init page helpers (BS Datepicker + BS Colorpicker + Select2 + Masked Input + Tags Inputs plugins)
            App.initHelpers(['datepicker', 'colorpicker', 'select2', 'masked-inputs', 'tags-inputs']);
        });
    </script>

</body>

</html>
