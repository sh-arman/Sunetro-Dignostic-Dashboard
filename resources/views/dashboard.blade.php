<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"/>
    <!-- Document title -->
    <title>Sunetro Dignostic Centre || Dashboard</title>
    <meta name="description" content="eledger - An Assistant for Your Business"/>
    <meta name="author" content="techlozi"/>
    <meta name="robots" content="noindex, nofollow"/>
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="assets/img/favicons/apple-touch-icon.png"/>
    <link rel="icon" href="assets/img/favicons/favicon.ico"/>
    <!-- Google fonts -->
    <link rel="stylesheet"
          href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400"/>
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="assets/css/font-awesome.css"/>
    <link rel="stylesheet" id="css-ionicons" href="assets/css/ionicons.css"/>
    <link rel="stylesheet" id="css-bootstrap" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" id="css-app" href="assets/css/app.css"/>
    <link rel="stylesheet" id="css-app-custom" href="assets/css/app-custom.css"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/js/plugins/select2/select2.min.css"/>
    <link rel="stylesheet" href="assets/js/plugins/select2/select2-bootstrap.css"/>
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
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="{{ route("Appointment.index") }}">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/apointment.jpg" alt="">
                                    <p class="font-500">Appointment</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="{{route('create_patient')}}">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/regi.jpg" alt="">
                                    <p class="font-500">Patient Regis.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- .col-sm-6 -->
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/emar.jpg" alt="">
                                    <p class="font-500">Emergency</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- .col-sm-6 -->
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/bill.png" alt="">
                                    <p class="font-500">Billing</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/28403518.jpg" alt="">
                                    <p class="font-500">Payment</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="{{route('AssignDoctorSchedule.create')}}">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/doc.jpg" alt="">
                                    <p class="font-500">Doctor Assign</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/path.jpg" alt="">
                                    <p class="font-500">Pathology</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/xray.jpg" alt="">
                                    <p class="font-500">Radiology</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/phar.jpg" alt="">
                                    <p class="font-500">Pharmacy</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="{{route('patient')}}">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/card.jpg" alt="">
                                    <p class="font-500">Id Card</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/hr.jpg" alt="">
                                    <p class="font-500">HRM</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- .col-sm-6 -->
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/blood.jpg" alt="">
                                    <p class="font-500">Blood Bank</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- .col-sm-6 -->
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/store.jpg" alt="">
                                    <p class="font-500">Store</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/inventory.jpg" alt="">
                                    <p class="font-500">Inventory</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2 col-xs-6">
                        <a class="card" href="#">
                            <div class="card-block">
                                <div class="text-center">
                                    <img src="assets/img/avatars/ambu.jpg" alt="">
                                    <p class="font-500">Ambulance</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- .row -->
            </div>
            <!-- .container-fluid -->
            <!-- End Page Content -->

        </main>

    </div>
    <!-- .app-layout-container -->
</div>
<nav class="nav1 hidden-lg hidden-md hidden-sm">
    <a href="products.html" class="nav__link1 nav__link1--active">
        <i class="fa fa-product-hunt nav__icon1"></i>
    </a>
    <a href="purchase.html" class="nav__link1">
        <i class="fa fa-cart-plus nav__icon1"></i>
    </a>
    <a href="selling.html" class="nav__link1">
        <i class="fa fa-shopping-bag nav__icon1"></i>
    </a>
    <a href="customer.html" class="nav__link1">
        <i class="fa fa-user-plus nav__icon1"></i>
    </a>
    <a href="details.html" class="nav__link1">
        <i class="ion-ios-book nav__icon1"></i>
    </a>
</nav>


<!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
<script src="assets/js/core/jquery.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/core/jquery.slimscroll.min.js"></script>
<script src="assets/js/core/jquery.scrollLock.min.js"></script>
<script src="assets/js/core/jquery.placeholder.min.js"></script>
<script src="assets/js/app.js"></script>
<script src="assets/js/app-custom.js"></script>

<!-- Page Plugins -->
</body>

</html>
