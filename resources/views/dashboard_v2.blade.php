<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Dashboard 2</title>

    <meta name="description" content="Stolas - Your Business Assistant" />
    <meta name="author" content="rustheme" />
    <meta name="robots" content="noindex, nofollow" />

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png" />
    <link rel="icon" href="assets/img/favicons/favicon.ico" />

    <!-- Google fonts -->
    <link rel="stylesheet"
        href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />

    <!-- Page JS Plugins CSS -->
    <link rel="stylesheet" href="assets/js/plugins/slick/slick.min.css" />
    <link rel="stylesheet" href="assets/js/plugins/slick/slick-theme.min.css" />

    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css" />
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css" />
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css" />
    <link rel="stylesheet" id="css-app" href="assets/css/app.css" />
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css" />
    <!-- End Stylesheets -->
</head>

<body class="app-ui layout-has-drawer layout-has-fixed-header">
    <div class="app-layout-canvas">
        <div class="app-layout-container">

            <!-- Drawer -->
            @include('nav')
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
                            <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button"
                                data-toggle="layout" data-action="sidebar_toggle">
                                <span class="sr-only">Toggle drawer</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                            <span class="navbar-page-title">Dashboard</span>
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
                    <!-- Stats -->
                    <div class="row">
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-blue bg-inverse" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Today's Appointment</p>
                                        <p class="h3 m-t-sm m-b-0">{{ $appointment }}</p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-calendar fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-inverse" style="background-color:#7DC855;" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Today's Billing</p>
                                        <p class="h3 m-t-sm m-b-0">{{ $today_bill }}</p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-hospital-o fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-purple bg-inverse" href="#">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Advances Appointment</p>
                                        <p class="h3 m-t-sm m-b-0">{{ $next_appointment }}</p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-bell fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-inverse" style=" background-color:#A85391;" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Biiling Amount</p>
                                        <p class="h3 m-t-sm m-b-0">
                                            ৳
                                            {{ isset($today_amount[0]->purchase_total) ? $today_amount[0]->purchase_total : 0 }}
                                        </p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-inverse" style=" background-color:#005E55;" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Today's Collection</p>
                                        <p class="h3 m-t-sm m-b-0">
                                            ৳ {{ isset($today_amount[0]->total_paid) ? $today_amount[0]->total_paid : 0 }}
                                        </p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-inverse" style="background-color:#FF2121;" href="#">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Due This Day</p>
                                        <p class="h3 m-t-sm m-b-0">
                                            ৳ {{ isset($today_amount[0]->purchase_total) ? $today_amount[0]->total_due : 0 }}
                                        </p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-blue bg-inverse" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Giveing Discount</p>
                                        <p class="h3 m-t-sm m-b-0">
                                            ৳
                                            {{ isset($today_amount[0]->total_discount) ? $today_amount[0]->total_discount : 0 }}
                                        </p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-inverse" style="background-color:#054576;" href="javascript:void(0)">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Today's Expenses</p>
                                        <p class="h3 m-t-sm m-b-0">
                                            ৳
                                            {{ isset($total_expense[0]->total_expense) ? $total_expense[0]->total_expense : 0 }}
                                        </p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- .col-sm-6 -->
                        @php
                            $collect = isset($today_amount[0]->total_paid) ? $today_amount[0]->total_paid : 0;
                            $expence = isset($total_expense[0]->total_expense) ? $total_expense[0]->total_expense : 0;
                        @endphp
                        <div class="col-sm-6 col-lg-4">
                            <a class="card bg-purple bg-inverse" href="#">
                                <div class="card-block clearfix">
                                    <div class="pull-right">
                                        <p class="h6 text-muted m-t-0 m-b-xs">Balances</p>
                                        <p class="h3 m-t-sm m-b-0">৳ {{ $collect - $expence }}</p>
                                    </div>
                                    <div class="pull-left m-r">
                                        <span class="img-avatar img-avatar-48 bg-gray-light-o"><i
                                                class="fa fa-money fa-1-5x"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <!-- .row -->
                    <!-- End stats -->

                    <div class="row">
                        <!-- Company overview Chart -->
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-block">
                                    <div class="row">
                                        <div class="col-xs-6 col-lg-4">
                                            <p class="h6 small text-muted">Total Bill...</p>
                                            <p class="h3 m-t-0 m-b-md">
                                                ৳
                                                {{ isset($all_amount[0]->purchase_total) ? $all_amount[0]->purchase_total : 0 }}
                                            </p>
                                            <div class="progress progress-mini m-b-sm">
                                                <div class="progress-bar progress-bar-green" role="progressbar"
                                                    aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 90%"></div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-lg-4 b-r">
                                            <p class="h6 small text-muted">Collection...</p>
                                            <p class="h3 m-t-0 m-b-md">
                                                ৳ {{ isset($all_amount[0]->total_paid) ? $all_amount[0]->total_paid : 0 }}
                                            </p>
                                            <div class="progress progress-mini m-b-sm">
                                                <div class="progress-bar progress-bar-green" role="progressbar"
                                                    aria-valuenow="76" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 76%"></div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-lg-4 b-r visible-lg">
                                            <p class="h6 small text-muted">Due...</p>
                                            <p class="h3 m-t-0 m-b-md">
                                                ৳ {{ isset($all_amount[0]->purchase_total) ? $all_amount[0]->purchase_total - $all_amount[0]->total_discount - $all_amount[0]->total_paid : 0 }}
                                            </p>
                                            <div class="progress progress-mini m-b-sm">
                                                <div class="progress-bar progress-bar-green" role="progressbar"
                                                    aria-valuenow="84" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 84%"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- .row -->
                                    <div class="row">
                                        <div class="col-xs-6 col-lg-4">
                                            <p class="h6 small text-muted">Discount...</p>
                                            <p class="h3 m-t-0 m-b-md">
                                                ৳{{ isset($all_amount[0]->total_discount) ? $all_amount[0]->total_discount : 0 }}
                                            </p>
                                            <div class="progress progress-mini m-b-sm">
                                                <div class="progress-bar progress-bar-green" role="progressbar"
                                                    aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 90%"></div>
                                            </div>
                                        </div>
                                        <div class="col-xs-6 col-lg-4">
                                            <p class="h6 small text-muted">Expense...</p>
                                            <p class="h3 m-t-0 m-b-md">
                                                ৳
                                                {{ isset($all_expense[0]->total_expense) ? $all_expense[0]->total_expense : 0 }}
                                            </p>
                                            <div class="progress progress-mini m-b-sm">
                                                <div class="progress-bar progress-bar-green" role="progressbar"
                                                    aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"
                                                    style="width: 90%"></div>
                                            </div>
                                        </div>

                                        {{--                                    @php --}}
                                        {{--                                        $collect =  isset($all_amount[0]->total_paid)? $all_amount[0]->total_paid:0; --}}
                                        {{--                                        $expence = isset($all_expense[0]->total_expense)? $all_expense[0]->total_expense:0; --}}
                                        {{--                                    @endphp --}}

                                        {{--                                    <div class="col-xs-6 col-lg-4 b-r"> --}}
                                        {{--                                        <p class="h6 small text-muted">Balances...</p> --}}
                                        {{--                                        <p class="h3 m-t-0 m-b-md">৳ {{  $collect -  $expence  }}</p> --}}
                                        {{--                                        <div class="progress progress-mini m-b-sm"> --}}
                                        {{--                                            <div class="progress-bar progress-bar-green" role="progressbar" --}}
                                        {{--                                                 aria-valuenow="76" aria-valuemin="0" aria-valuemax="100" --}}
                                        {{--                                                 style="width: 76%"></div> --}}
                                        {{--                                        </div> --}}
                                        {{--                                    </div> --}}
                                    </div>
                                </div>
                                <!-- .card-block -->
                            </div>
                            <!-- .card -->
                        </div>
                    </div>
                    <div class="row">
                        <!-- Company overview Chart -->
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <form class="form-horizontal" action="base_forms_pickers_select.html"
                                            method="post" onsubmit="return false;">
                                            <div class="form-group">
                                                <label class="col-md-12" for="example-daterange1">View the report
                                                    using the
                                                    date range</label>
                                                <div class="col-md-8">
                                                    <div class="input-group" data-date-format="yyyy-mm-dd">
                                                        <input class="form-control" type="date"
                                                            name="example-daterange1" id="from_date"
                                                            autocomplete="off" placeholder="From">
                                                        <span class="input-group-addon"><i
                                                                class="ion-chevron-right"></i></span>
                                                        <input class="form-control" type="date"
                                                            name="example-daterange2" id="to_date"
                                                            autocomplete="off" placeholder="To">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <button class="btn btn-app" type="button"
                                                        onclick="seach_result()">Check</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-block" id="search_result">

                                    <!-- .row -->
                                    {{--                                <div class="row"> --}}
                                    {{--                                    <div class="col-xs-6 col-lg-4"> --}}
                                    {{--                                        <p class="h6 small text-muted">Discount...</p> --}}
                                    {{--                                        <p class="h3 m-t-0 m-b-md">৳ 5,65,000</p> --}}
                                    {{--                                        <div class="progress progress-mini m-b-sm"> --}}
                                    {{--                                            <div class="progress-bar progress-bar-green" role="progressbar" --}}
                                    {{--                                                 aria-valuenow="90" aria-valuemin="0" aria-valuemax="100" --}}
                                    {{--                                                 style="width: 90%"></div> --}}
                                    {{--                                        </div> --}}
                                    {{--                                    </div> --}}
                                    {{--                                    <div class="col-xs-6 col-lg-4"> --}}
                                    {{--                                        <p class="h6 small text-muted">Expense...</p> --}}
                                    {{--                                        <p class="h3 m-t-0 m-b-md">৳ 5,65,000</p> --}}
                                    {{--                                        <div class="progress progress-mini m-b-sm"> --}}
                                    {{--                                            <div class="progress-bar progress-bar-green" role="progressbar" --}}
                                    {{--                                                 aria-valuenow="90" aria-valuemin="0" aria-valuemax="100" --}}
                                    {{--                                                 style="width: 90%"></div> --}}
                                    {{--                                        </div> --}}
                                    {{--                                    </div> --}}
                                    {{--                                    <div class="col-xs-6 col-lg-4 b-r"> --}}
                                    {{--                                        <p class="h6 small text-muted">Balances...</p> --}}
                                    {{--                                        <p class="h3 m-t-0 m-b-md">৳ 3,65,000</p> --}}
                                    {{--                                        <div class="progress progress-mini m-b-sm"> --}}
                                    {{--                                            <div class="progress-bar progress-bar-green" role="progressbar" --}}
                                    {{--                                                 aria-valuenow="76" aria-valuemin="0" aria-valuemax="100" --}}
                                    {{--                                                 style="width: 76%"></div> --}}
                                    {{--                                        </div> --}}
                                    {{--                                    </div> --}}
                                    {{--                                </div> --}}
                                </div>
                                <!-- .card-block -->
                            </div>
                            <!-- .card -->
                        </div>
                    </div>
                </div>
                <!-- .container-fluid -->
                <!-- End Page Content -->

            </main>

        </div>
        <!-- .app-layout-container -->
    </div>

    <div class="app-ui-mask-modal"></div>
    <script>
        function seach_result() {
            var from_date = $("#from_date").val();
            var to_date = $("#to_date").val();
            $.ajax({
                url: "{{ route('dashboard_search') }}",
                type: "get",
                data: {
                    from_date: from_date,
                    to_date: to_date
                },
                success: function(response) {
                    $("#search_result").html(response);
                    // You will get response from your PHP page (what you echo or print)
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log(textStatus, errorThrown);
                }
            });
        }
    </script>
    <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
    <script src="assets/js/core/jquery.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/core/jquery.slimscroll.min.js"></script>
    <script src="assets/js/core/jquery.scrollLock.min.js"></script>
    <script src="assets/js/core/jquery.placeholder.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/app-custom.js"></script>

    <!-- Page Plugins -->
    <script src="assets/js/plugins/slick/slick.min.js"></script>
    <script src="assets/js/plugins/chartjs/Chart.min.js"></script>
    <script src="assets/js/plugins/flot/jquery.flot.min.js"></script>
    <script src="assets/js/plugins/flot/jquery.flot.pie.min.js"></script>
    <script src="assets/js/plugins/flot/jquery.flot.stack.min.js"></script>
    <script src="assets/js/plugins/flot/jquery.flot.resize.min.js"></script>

    <!-- Page JS Code -->
    <script src="assets/js/pages/index.js"></script>
    <script>
        $(function() {
            // Init page helpers (Slick Slider plugin)
            App.initHelpers('slick');
        });
    </script>

</body>

</html>
