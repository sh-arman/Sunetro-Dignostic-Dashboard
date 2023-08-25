<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>

    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Blank Prescription</title>

    <meta name="description" content="AppUI - Admin Dashboard Template & UI Framework"/>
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

					Your &ndash; Settings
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
                <h2 class="section-title">Reset your password</h2>
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>{{ $message }}</strong>
                    </div>
                @endif
                <div class="row">


                    <div class="offset-2 col-md-8">
                        <!-- Floating Labels -->
                        <div class="card">
                            <div class="card-block">
                                <form class="fieldset" action="/settings" method="post">
                                    @csrf
                                    <h4 class="m-t-sm m-b">Current info</h4>

                                    <div class="form-group row">
                                        <div class="col-xs-6">
                                            <label for="exampleInputPhone1">Email</label>
                                            <input type="email" class="form-control" disabled
                                                   id="exampleInputPhone1"
                                                   value="{{ \Illuminate\Support\Facades\Auth::user()->email }}"/>
                                        </div>
                                    </div>
                                    <hr>
                                    <h4 class="m-t-md m-b">Change password</h4>
                                    <div class="form-group row">
                                        <div class="col-xs-12">
                                            <label for="exampleInputPhone1">New Email</label>
                                            <input type="email" class="form-control" id="exampleInputPhone1"
                                                   required name="email"/>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-xs-6">
                                            <label for="exampleInputPassword3">New password</label>
                                            <input type="password" class="form-control" id="exampleInputPassword3"
                                                   required name="pass2"/>
                                        </div>
                                        <div class="col-xs-6">
                                            <label for="exampleInputPassword2">Confirm new password</label>
                                            <input type="password" class="form-control" id="exampleInputPassword2"
                                                   required name="pass3"/>
                                        </div>
                                    </div>
                                    <div class="row narrow-gutter">
                                        <div class="col-xs-6">
                                            <a href="/index">

                                                <button type="button" class="btn btn-default btn-block">Cancel</button>
                                            </a>
                                        </div>
                                        <div class="col-xs-6">
                                            <button type="submit" class="btn btn-app btn-block">Save<span
                                                    class="hidden-xs"> changes</span></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- .card-block -->
                        </div>
                        <!-- .card -->
                        <!-- End Floating Labels -->
                    </div>
                </div>
            </div>

            <!-- End Page Content -->
        </main>

    </div>
    <!-- .app-layout-container -->
</div>
<!-- End Apps Modal -->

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

</body>

</html>
