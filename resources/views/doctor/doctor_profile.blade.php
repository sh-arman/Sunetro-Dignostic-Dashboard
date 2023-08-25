<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Doctor Profile</title>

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

                Doctor Profile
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
                                    <a href="#btabs-static-detail">Doctor Detail</a>
                                </li>
                                <li>
                                    <a href="#btabs-static-appointment">Appointment</a>
                                </li>
                                <li>
                                    <a href="#btabs-static-document">Document</a>
                                </li>
                            </ul>
                            <div class="card-block tab-content">
                                <div class="tab-pane active" id="btabs-static-detail">
                                    <div class="card">
                                        <div class="card-block">
                                            <div class="row">
                                                <div class="card-block clearfix">
                                                    <div class="pull-right">
                                                        <div class="text-center">
                                                            @if ($doctors->picture)
                                                                <img class="img-avatar"
                                                                     src="{{ asset('/image/' . $doctors->picture)}}"
                                                                     alt=""/>
                                                                <p class="h6 profile-title m-t m-b-xs">ID:
                                                                    D-{{ $doctors->id }}</p>
                                                            @else
                                                                <img class="img-avatar"
                                                                     src="{{ asset('assets/img/avatars/doc.jpg' )}}"
                                                                     alt=""/>
                                                                <p class="h6 profile-title m-t m-b-xs">ID:
                                                                    D-{{ $doctors->id }}</p>
                                                            @endif
                                                            {{-- <img class="img" style="width: 100px; height:30px;" src="{{ asset('assets/img/photos/0_1.png')}}" alt="barcode" />
                                                            <p>Doctor ID: D-{{ $doctors->id }}</p> --}}
                                                        </div>
                                                    </div>
                                                    <div class="pull-left">
                                                        <p><small>
                                                                <b>Name: </b>{{$doctors->doctor_name}}<br>
                                                                <b>Phone: </b>{{$doctors->phone}} <br>
                                                                <b>NID: </b>{{$doctors->nid}} <br>
                                                                <b>Email: </b>{{$doctors->email}}<br>
                                                                <b>Password: </b>********** <br>
                                                                <b>Sex: </b>{{$doctors->gender}} ||
                                                                <b>Age: </b>{{$doctors->age()}} <br>
                                                                <b>Address: </b>{{$doctors->address}}
                                                                <hr>
                                                                <h6>Profile info</h6>
                                                                <b>Designation: </b>{{$doctors->designation}}<br>
                                                                <b>Specialist: </b>{{$doctors->specialist}} <br>
                                                                <b>Biography: </b>{{$doctors->bio}}<br>
                                                                <b>Education: </b>{{$doctors->education}}<br>
                                                                <b>Status: </b>{{$doctors->status}}
                                                            </small>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- .card-block -->
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="btabs-static-appointment">
                                    <div class="card">
                                        <div class="card-block">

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
                                                                    <th>Date</th>
                                                                    <th>Patient Name</th>
                                                                    <th>Age</th>
                                                                    <th>Room No</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @if(!empty($appointment_details))
                                                                    @foreach($appointment_details as $row)
                                                                        <tr>
                                                                            <td class="text-center">{{ $loop->iteration  }}</td>
                                                                            <td class="font-400">
                                                                                A- {{ date('Y', strtotime($row->app_date)) }}-{{ date('m', strtotime($row->app_date)) }}-{{ $row->id  }}
                                                                            </td>
                                                                            <td>{{ date('d M,Y',strtotime($row->app_date)) }}</td>
                                                                            <td>{{ $row->fullname }}</td>
                                                                            <td>{{ $row->age }}</td>
                                                                            <td>{{ $row->room_no }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                @endif


                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="btabs-static-document">
                                    <div class="card">
                                        <div class="card-block">
                                            <form class="form-horizontal m-t-sm" action="base_forms_elements_modern.html" method="post" onsubmit="return false;">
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
