<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Package List</title>

    <meta name="description" content="Stolas - Your Business Assistant"/>
    <meta name="author" content="rustheme"/>
    <meta name="robots" content="noindex, nofollow"/>

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>

    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <link rel="stylesheet" href="assets/js/plugins/datatables/jquery.dataTables.min.css"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css"/>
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
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#header-navbar-collapse" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout"
                                data-action="sidebar_toggle">
                            <span class="sr-only">Toggle drawer</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <span class="navbar-page-title">

					All &ndash; Package's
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
                        <div class="card">
                            <div class="card-header">
                                <h4>#Service list</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{ route("package.create") }}"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Add
                                            New</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                    <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Package Name</th>
                                        <th>Description</th>
                                        <th>Rate</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php
                                        $i=1;
                                    @endphp
                                    @foreach ($packages as $package)
                                        <tr>
                                            <td class="text-center">{{$i++}}</td>
                                            <td class="font-400">{{$package->p_name}}</td>
                                            <td>{{$package->desc}} </td>
                                            <td style=" width: 15%">৳{{$package->total}}/-</td>
                                            <td>
                                                @if($package->status =='Active')
                                                    <span class="label m-r-xs"
                                                          style=" background-color: green;">{{ $package->status }}</span>
                                                @else
                                                    <span class="label m-r-xs"
                                                          style=" background-color: red;">{{ $package->status }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="{{ route("package_delete",$package->p_name) }}"
                                                       onclick="javascript:return confirm('Are you sure you want to delete this?')"
                                                       class="btn btn-xs btn-default" type="button"
                                                       data-toggle="tooltip" title="Remove"><i
                                                            class="ion-close"></i></a>
                                                    {{--                                                <a href="package_edit.html"><button class="btn btn-xs btn-default" title="Edit"><i class="ion-edit"></i></button></a>--}}
                                                    <button class="btn btn-xs btn-default" type="button"
                                                            data-toggle="modal"
                                                            data-target="#modal-normal{{$package->id}}"
                                                            title="Details"><i class="fa fa-file-o"></i></button>


                                                </div>
                                                <div class="modal" id="modal-normal{{$package->id}}" tabindex="-1"
                                                     role="dialog"
                                                     aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="card-header bg-green bg-inverse">
                                                                <h4>Package &amp; Details</h4>
                                                                <ul class="card-actions">
                                                                    <li>
                                                                        <button data-dismiss="modal" type="button"><i
                                                                                class="ion-close"></i></button>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="card-block">
                                                                <h5>{{$package->p_name}}</h5>
                                                                <p>{{$package->desc}}</p>
                                                                <h6>Status:


                                                                    @if($package->status =='Active')
                                                                        <span class="label m-r-xs"
                                                                              style=" background-color: green;">{{ $package->status }}</span>
                                                                    @else
                                                                        <span class="label m-r-xs"
                                                                              style=" background-color: red;">{{ $package->status }}</span>
                                                                    @endif


                                                                </h6>
                                                                <table class="table table-condensed">
                                                                    <thead>
                                                                    <tr>
                                                                        <th class="text-center" style="width: 20px;">#
                                                                        </th>
                                                                        <th>Items</th>
                                                                        <th class="w-15">Quantity</th>
                                                                    </tr>
                                                                    </thead>
                                                                    @php
                                                                        $item = \App\package::where("p_name",$package->p_name)->get();
                                                                    @endphp
                                                                    <tbody>

                                                                    @if(!empty($item))

                                                                        @foreach($item as $row)
                                                                            <tr>
                                                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                                                <td>{{ $row->item_name }}</td>
                                                                                <td>{{ $row->qunatity }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endif

                                                                    </tbody>
                                                                    <tfoot>
                                                                    <tr>
                                                                        <td class="text-center">#</td>
                                                                        <td><b>Total</b></td>
                                                                        <td><b>৳ {{ $package->total }}</b></td>
                                                                    </tr>
                                                                    </tfoot>
                                                                </table>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button class="btn btn-sm btn-default" type="button"
                                                                        data-dismiss="modal">Close
                                                                </button>
                                                                <button class="btn btn-sm btn-app" type="button"
                                                                        data-dismiss="modal"><i
                                                                        class="ion-checkmark"></i> Ok
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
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
            <!-- End Page Content -->
        </main>

    </div>
    <!-- .app-layout-container -->
</div>
<!-- .app-layout-canvas -->


<div class="app-ui-mask-modal"></div>

<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="assets/js/core/jquery.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/core/jquery.slimscroll.min.js"></script>
<script src="assets/js/core/jquery.scrollLock.min.js"></script>
<script src="assets/js/core/jquery.placeholder.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/app-custom.js"></script>
<script src="assets/js/plugins/datatables/jquery.dataTables.min.js"></script>

<!-- Page JS Code -->
<script src="assets/js/pages/base_tables_datatables.js"></script>
<script>
    $(function () {
        // Init page helpers (Table Tools helper)
        App.initHelpers('table-tools');
    });
</script>

</body>

</html>
