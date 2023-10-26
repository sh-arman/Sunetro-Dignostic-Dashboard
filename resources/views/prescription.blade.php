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


            @include('nav')

        <main class="app-layout-content" style="padding: 0 !important;">


            <!-- Page Content -->

            <div class="container">
                <div class="card">
                    <div class="row">
                        <div class="collapse navbar-collapse" id="header-navbar-collapse">
                            <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                                <li>
                                    <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i>
                                        <span>Print</span></a>

                                    @if (isset($bill->id))
                                        <a href="{{ route('billing_invoice', $bill->id) }}"><i class="ion-printer m-r-xs"></i>
                                            <span>View Invoice</span></a>
                                    @endif
                                </li>
                            </ul>
                        </div>

                        <div class="col-md-12">
                            <div class="js-slider slick-nav-white slick-nav-hover">
                                <div>
                                    <img class="img-responsive" src="{{ asset("assets/img/logo/logo6.png") }}" width="100%"  alt=""/>
                                </div>
                                <div style=" border-bottom: 1px solid #179AE8;">
                                    <b>Appointment ID:  </b>A-{{ date("Y",strtotime($appointment->created_at)) }}-{{ date("m",strtotime($appointment->created_at)) }}-{{ $appointment->id }} <br>
                                    <b>Name: </b>{{ $appointment->fullname }} &nbsp;<b>Age: </b>{{ $appointment->age }} &nbsp;&nbsp; <b>BP: </b>{{ $appointment->bp }} &nbsp;&nbsp; <b>Weight: </b>{{ $appointment->weight }}Kg &nbsp;&nbsp; <b>Mobile: </b>{{ $appointment->phone }} &nbsp;&nbsp; <b>Gender: </b>{{ $appointment->gender }}
                                </div>
                            </div>
                        </div>


                        <div class="card-block" >

                            <div style="border-left: 1.8px solid #179AE8; height: 65%; position:absolute; left: 25%; margin-top: -1rem;"></div>

                            <h1 style="left: 28%; position:absolute; margin-top: -1rem;" >&#8478;</h1>

                            <img src="{{ asset("assets/img/logo/logo2.jpeg") }}"
                                style="width:35%; opacity:3%; margin: auto; display: block; margin-top: 10rem;"
                                alt=""/>
                        </div>
                    </div>

                    {{-- <footer style="position:absolute; bottom: -1rem; left: 20%;">
                    </footer> --}}

                </div>
                <p style="position:absolute; left: 20%; font-weight: bold; text-align:center; font-size: 14px; bottom: 0;">সুনেত্র ডায়াগনস্টিক সেন্টার,  নেত্রকোনা - সিরিয়াল: ০১৭৫৬-০৩০০৩৮ (শুক্রবার)</p>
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
