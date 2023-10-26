<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Blank Prescription</title>
    <meta name="description" content="eledger - An Assistant for Your Business" />
    <meta name="author" content="techlozi" />
    <meta name="robots" content="noindex, nofollow" />
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="../../assets/img/favicons/apple-touch-icon.png" />
    <link rel="icon" href="../../assets/img/favicons/favicon.ico" />
    <!-- Google fonts -->
    <link rel="stylesheet"
        href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />
    <!-- AppUI CSS stylesheets -->
    <link rel="stylesheet" id="css-font-awesome" href="../../assets/css/font-awesome.css" />
    <link rel="stylesheet" id="css-ionicons" href="../../assets/css/ionicons.css" />
    <link rel="stylesheet" id="css-bootstrap" href="../../assets/css/bootstrap.css" />
    <link rel="stylesheet" id="css-app" href="../../assets/css/app.css" />
    <link rel="stylesheet" id="css-app-custom" href="../../assets/css/app-custom.css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- End Stylesheets -->
</head>

<body class="app-ui layout-has-drawer layout-has-fixed-header">
    <div class="app-layout-canvas">
        <div class="app-layout-container">

            <!-- Drawer -->
            @include('nav')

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
                            <span class="navbar-page-title">

                                Blank &ndash; Prescription
                            </span>
                        </div>

                        <div class="collapse navbar-collapse" id="header-navbar-collapse">
                            <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                                <li>
                                    <a href="#" onclick="App.initHelper( 'print-page' );"><i
                                            class="ion-printer m-r-xs"></i>
                                        <span>Print</span></a>

                                    @if (isset($bill->id))
                                        <a href="{{ route('billing_invoice', $bill->id) }}"><i
                                                class="ion-printer m-r-xs"></i>
                                            <span>View Invoice</span></a>
                                    @endif
                                </li>
                            </ul>
                            <!-- .navbar-right -->
                        </div>
                    </div>
                    <!-- .container-fluid -->
                </nav>
                <!-- .navbar-default -->
            </header>
            <!-- End header -->

                    <div class="collapse navbar-collapse" id="header-navbar-collapse">
                        <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                            <li>
                                <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i>
                                    <span>Print</span></a>
                            </li>
                        </ul>
                        <!-- .navbar-right -->
                    </div>
                </div>
                <!-- .container-fluid -->
            </nav>
            <!-- .navbar-default -->
            <div class="row">
                <div class="col-md-12" style="margin-bottom: -1.5rem !important;">
                    <div class="js-slider slick-nav-white slick-nav-hover">
                        <div>
                            <img class="img-responsive" src="{{ asset("assets/img/logo/logo6.png") }}" width="100%"  alt=""/>
                        </div>
                    </div>
                </div>
                 <div class="card-header">
                    <div style=" border-bottom: 1px solid #179AE8;">
                        <b>Appointment ID:  </b>A-{{ date("Y",strtotime($appointment->created_at)) }}-{{ date("m",strtotime($appointment->created_at)) }}-{{ $appointment->id }} <br>
                        <b>Name: </b>{{ $appointment->fullname }} &nbsp;&nbsp; <b>Age: </b>{{ $appointment->age }} &nbsp;&nbsp; <b>BP: </b>{{ $appointment->bp }} &nbsp;&nbsp; <b>Weight: </b>{{ $appointment->weight }}Kg &nbsp;&nbsp; <b>Mobile: </b>{{ $appointment->phone }} &nbsp;&nbsp; <b>Gender: </b>{{ $appointment->gender }}

                        {{-- <div class="col pull-left">
                             <p class="text-left">
                                <small style="font-size: 12.2px; font-weight:bold;">

                                    <b style="font-size: 20px; font-weight:bold;">এম এ হালিম খান ড</b> <br>
                                    এমবিবিএস, বিসিএস (স্বাস্থ্য) <br>
                                    এমডি- এন্ডোক্রাইকোলজি এবং মেটাবলিজম <br>
                                    ক্লিনিক্যাল এন্ডোক্রাইকোলজি বিষয়ে উচ্চতর প্রশিক্ষণ প্রাপ্ত (সিংগাপুর) <br>
                                    মেম্বার, আমেরিকান ডায়াবেটিস এসোসিয়েশন (এডিএ) <br>
                                    মেম্বার, আমেরিকান এসোসিয়েশন অফ ক্লিনিক্যাল এন্ডোক্রাইনোলজি (এএসিএ) <br>
                                    সহযোগী অধ্যাপক ও বিভাগীয় প্রধান - এন্ডোক্রাইনোলজি বিভাগ <br>
                                    শহীদ সোহরাওয়ার্দী মেডিকেল কলেজ ও হাসপাতাল, ঢাকা
                                </small>
                            </p>

                            @php
                            $barID = 'A-'.date("Y",strtotime($appointment->created_at)).'-'.date("m",strtotime($appointment->created_at)).'-'.$appointment->id;
                            @endphp
                            <img
                                src="data:image/png;base64,{{DNS1D::getBarcodePNG($barID, 'C39')}}"
                                alt="barcode"/><br>
                            <p>
                                <small>
                                    <b>Appointment ID: A-{{ date("Y",strtotime($appointment->created_at)) }}-{{ date("m",strtotime($appointment->created_at)) }}-{{ $appointment->id }} </b><br>
                                    <b>Patient Name: </b>{{ $appointment->fullname }} | <b>Gender: </b>{{ $appointment->gender }}  | <b>Age: </b>{{ $appointment->age }}<br>
                                    <b>Phone: </b>{{ $appointment->phone }} <br>
                                    <b>Weight: </b>{{ $appointment->weight }}Kg <br>
                                    <b>BP: </b>{{ $appointment->bp }} <br>
                                    <b>Serial: </b>{{ $appointment->sl }} | <b>Room: </b>{{ $appointment->room_no }}  <br>
                                    <b>Date: </b>{{ date("d M,Y",strtotime($appointment->app_date)) }}
                                </small>
                            </p>
                        </div>
                        <div class="col">
                            <p class="text-right">
                                <small style="font-size: 12.2px; font-weight:bold;">

                                    <b style="font-size: 20px; font-weight:bold;">Dr. M A Halim Khan</b> <br>
                                    MBBS, BCS ( Health ) <br>
                                    MD- Endocrinology & Metabolism <br>
                                    Trained on advanced Endocrinology (Singapore ) <br>
                                    Trained on advanced Diabetology ( Boston ,USA) <br>
                                    Associate Professor & Head of the Department of Endocrinology <br>
                                    Shaheed Suhrawardy medical college & hospital <br>
                                    Diabetes ,Thyroid & Hormone Specialist <br>
                                    BMDC registration no : A-39336
                                </small>
                            </p>
                        </div> --}}
                    </div>
                </div>
                <div class="card-block" >

                    <div style="border-left: 1.8px solid #179AE8; height: 100%; position:absolute; left: 25%;"></div>

                    <h1 style="left: 28%; position:absolute;" >&#8478;</h1>

                    <img src="{{ asset("assets/img/logo/logo2.jpeg") }}"
                        style="width:35%; opacity:3%; margin: auto; display: block; margin-top: 10rem;"
                        alt=""/>
                </div>
                <footer style="position:absolute; bottom: -1rem; left: 20%;">
                    <p style="font-weight: bold; font-size: 14px;">সুনেত্র ডায়াগনস্টিক সেন্টার,  নেত্রকোনা - সিরিয়াল: ০১৭৫৬-০৩০০৩৮ (শুক্রবার)</p>
                </footer>
            </div>

        </header>

        <!-- End header -->
        <main class="app-layout-content">


            <!-- Page Content -->
            {{--
            <div class="container">
                <div class="card">
                    <div class="row">

                        <div class="col-md-12">
                            <div class="js-slider slick-nav-white slick-nav-hover">
                                <div>
                                    <img class="img-responsive" src="{{ asset("assets/img/logo/logo5.png") }}" width="100%"  alt=""/>
                                </div>
                            </div>
                        </div>
                         <div class="card-header">
                            <div class="col-md-12" style="margin-top: -20px; border-bottom: 1px solid #9C9C9C;">
                                <div class="col-md-6 pull-left">
                                    @php
                                    $barID = 'A-'.date("Y",strtotime($appointment->created_at)).'-'.date("m",strtotime($appointment->created_at)).'-'.$appointment->id;
                                    @endphp
                                    <img
                                        src="data:image/png;base64,{{DNS1D::getBarcodePNG($barID, 'C39')}}"
                                        alt="barcode"/><br>
                                    <p>
                                        <small>
                                            <b>Appointment ID: A-{{ date("Y",strtotime($appointment->created_at)) }}-{{ date("m",strtotime($appointment->created_at)) }}-{{ $appointment->id }} </b><br>
                                            <b>Patient Name: {{ $appointment->fullname }}</b><br>
                                            <b>Phone: </b>{{ $appointment->phone }} <br>
                                            <b>Age: </b>{{ $appointment->age }} ||
                                            <b>Gender: </b>{{ $appointment->gender }} || <b>BP: </b>{{ $appointment->bp }}
                                            <br>
                                            <b>Address: </b>{{$appointment->address}}
                                        </small>
                                    </p>
                                </div>
                                <div class="col-md-6 text-right">
                                    <b>Serial: {{ $appointment->sl }}</b> || <b>{{ $appointment->room_no }}</b> || Date: {{ date("d M,Y",strtotime($appointment->app_date)) }}<br>
                                    <p><small> Doctor name: <b>{{ $doctor->doctor_name }}</b> <br>
                                            {{ $doctor->bio }}
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card-block" style="min-height: 50vh;">
                            <h1>&#8478;</h1>

                            <img src="{{ asset("assets/img/logo/logo2.jpeg") }}"
                                style="width:30%; opacity:30%; margin: auto; display: block; margin-top: 6rem;"
                                alt=""/>
                        </div>


                    </div>
                    --}}

            </div>
            <!-- End Page Content -->
        </main>

        </div>
        <!-- .app-layout-container -->
    </div>

    <div class="app-ui-mask-modal"></div>

    <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
    <script src="../../assets/js/core/jquery.min.js"></script>
    <script src="../../assets/js/core/bootstrap.min.js"></script>
    <script src="../../assets/js/core/jquery.slimscroll.min.js"></script>
    <script src="../../assets/js/core/jquery.scrollLock.min.js"></script>
    <script src="../../assets/js/core/jquery.placeholder.min.js"></script>
    <script src="../../assets/js/app.js"></script>
    <script src="../../assets/js/app-custom.js"></script>


</body>

</html>
