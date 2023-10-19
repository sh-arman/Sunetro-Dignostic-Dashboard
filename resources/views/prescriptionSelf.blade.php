<!DOCTYPE html>

<html class="app-ui">

<head>
    <!-- Meta -->
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    <!-- Document title -->
    <title>Sunetro Dignostic Centre|| Self Prescription</title>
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

            <main class="app-layout-content">
                <!-- Page Content -->
                <div class="container">
                    <div class="card">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="js-slider slick-nav-white slick-nav-hover">
                                    <div>
                                        <img class="img-responsive" src="{{ asset('assets/img/logo/logo5.png') }}"
                                            width="100%" alt="" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card-header">
                                    <div class=""
                                        style="display: flex; justify-content: space-between;  margin-top: -20px; border-bottom: 1px solid #9C9C9C;">
                                        <div style="width: 50%;">
                                            @php
                                                $barID = 'A-' . date('Y', strtotime($appointment->created_at)) . '-' . date('m', strtotime($appointment->created_at)) . '-' . $appointment->id;
                                            @endphp
                                            <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($barID, 'C39') }}"
                                                alt="barcode" /><br>

                                            <div style="display: flex;  justify-content: space-between;">
                                                <small style="width: 70%;">

                                                    <b>Appointment ID:
                                                        A-{{ date('Y', strtotime($appointment->created_at)) }}-{{ date('m', strtotime($appointment->created_at)) }}-{{ $appointment->id }}
                                                    </b><br>
                                                    <b>Patient Name: {{ $appointment->fullname }}</b><br>
                                                    <b>Address: </b>{{ $appointment->address }}
                                                    <b>Gender: </b>{{ $appointment->gender }} <br>
                                                    <b>Age: </b>{{ $appointment->age }} <br>
                                                    <b>BP: </b>{{ $appointment->bp }} <br>
                                                    <b>Phone: </b>{{ $appointment->phone }} <br>

                                                </small>
                                                <small style="width: 30%;">

                                                    <b>Date: </b>
                                                    {{ date('d M,Y', strtotime($appointment->app_date)) }}<br>
                                                    <b>Doctor Name: </b>{{ $doctor->doctor_name }} <br>
                                                    <b>Serial No:</b> {{ $appointment->sl }} <br>
                                                    <b>{{ $appointment->room_no }} </b> <br>

                                                </small>
                                            </div>
                                        </div>
                                        <div style="width: 50%;">
                                            {{-- <p>
                                            Dr. M.A. Halim Khan <br>
                                            MBBS(Dhaka), BCS (Health) <br>
                                            MD-Endocrinology & Metabolism <br>
                                            Trained in Advanced Endocrinology (Singapore) <br>
                                            Trained in Advanced Diabetology (Boston, USA) <br>
                                            Member, American Diabetes Association (ADA) <br>
                                            Member, American Association of Clinical Endocrinology (AACE) <br>
                                            Assistant Professor-Department, Of Endocrinology <br>
                                            Shaheed Suhrawardy Medical College & Hospital, Dhaka <br>

                                        </p> --}}
                                            <img class="img-responsive" style="width: 100%;"
                                                src="{{ asset('assets/img/logo/halim-details1.png') }}"
                                                alt="" />
                                        </div>
                                    </div>
                                </div>
                                <div class="card-block" style="min-height: 50vh;">
                                    <h1>&#8478;</h1>
                                    <img src="{{ asset('assets/img/logo/logo2.jpeg') }}"
                                        style="width:30%; opacity:30%; margin: auto; display: block; margin-top: 6rem;"
                                        alt="" />
                                </div>
                            </div>

                        </div>
                    </div>
                    <footer style="display: flex; justify-content: space-around; font-size: 12px;">
                        <div class="text-center">
                            <p style="font-weight: bold;">চেম্বার-১ <br>
                                ল্যাবএইড ডায়াগনস্টিক, মেরুল বাড্ডা,ঢাকা <br>
                                <b style="color: red; font-weight: bold;">মোবাইলঃ ০১৭৬৬-৬৬০২০৮</b> <br>
                                (শনি,সোম ও বুধবার, সন্ধ্যা ৭ টা থেকে রাত ১০টা)
                            </p>
                        </div>
                        <div class="text-center">
                            <p style="font-weight: bold;">চেম্বার-২ <br>
                                পপুলার ডায়াগনস্টিক সেন্টার লিঃ (বাড্ডা শাখা)<br>
                                <b style="color: red; font-weight: bold;">হটলাইনঃ ০৯৬১৩-৭৮৭৮০৯, ০৯৬৬৬-৭৮৭৮০৯</b> <br>
                                (রবি,মঙ্গল ও বৃহস্পতিবার, সন্ধ্যা ৬:৩০ থেকে রাত ৮:৩০)
                            </p>
                        </div>
                        <div class="text-center">
                            <p style="font-weight: bold;">চেম্বার-৩ <br>
                                ফরাজী হাসপাতাল, বনশ্রী, ঢাকা<br>
                                <b style="color: red; font-weight: bold;">মোবাইলঃ ০১৭৬৬-১১১১৩৭</b> <br>
                            </p>
                        </div>
                    </footer>
                </div>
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
