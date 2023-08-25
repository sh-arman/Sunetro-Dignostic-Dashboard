<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Billing List</title>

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

                All &ndash; Bill's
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
                                <h4>#Bill list</h4>
                                <ul class="card-actions">
                                    <li>
                                        <a href="{{ route("billing.create") }}"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;New Billing</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-block">
                                <table class="table table-bordered table-vcenter table-condensed js-dataTable-full">
                                    <thead>
                                    <tr>
                                        <th class="text-center"></th>
                                        <th>Billing Date</th>
                                        <th>Bill Id</th>
                                        <th>Patient Name</th>
                                        <th>Bill Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if(!empty($bill_list))
                                        @foreach($bill_list as $row)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ date("d M,Y",strtotime($row->date)) }}</td>
                                                <td class="font-400">{{ $row->bill_id }}</td>
                                                <td>{{ $row->fullname }}</td>
                                                <td>৳ {{ $row->final_total }}/-</td>
                                                <td>
                                                    @if($row->t_paid+$row->t_discount==$row->sub_total)
                                                        <span class="label m-r-xs"
                                                              style=" background-color: green;">Paid</span>
                                                    @elseif($row->due==$row->final_total)
                                                        <span class="label m-r-xs"
                                                              style=" background-color: red;">Unpaid</span>
                                                    @else
                                                        <span class="label m-r-xs"
                                                              style=" background-color: red;">Due</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <a href="{{ route("billing_invoice",$row->id) }}">
                                                            <button class="btn btn-xs btn-default" title="View"><i
                                                                    class="fa fa-eye"></i></button>
                                                        </a>
                                                        <a href="{{ route("billing.edit",$row->id) }}"
                                                           onclick="javascript:return confirm('Are you sure you want to delete this Invoice?')">
                                                            <button class="btn btn-xs btn-default" title="Edit"><i
                                                                    class="ion-trash-a"></i></button>
                                                        </a>
                                                        <a href="{{ route("bill_details",$row->bill_id) }}">
                                                            <button class="btn btn-xs btn-default" type="button"
                                                                    data-toggle="tooltip" title=""
                                                                    data-original-title="Statement"><i
                                                                    class="fa fa-align-left"></i></button>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                            <!-- .card-block -->
                        </div>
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
