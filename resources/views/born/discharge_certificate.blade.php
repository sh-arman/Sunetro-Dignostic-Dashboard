<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
  <!-- Document title -->
  <title>Sunetro Dignostic Centre|| Discharge Certificate </title>
  <meta name="description" content="eledger - An Assistant for Your Business" />
  <meta name="author" content="techlozi" />
  <meta name="robots" content="noindex, nofollow" />
  <!-- Favicons -->
  <link rel="apple-touch-icon" href="{{ asset('assets/img/favicons/apple-touch-icon.png') }}" />
  <link rel="icon" href="{{ asset('assets/img/favicons/favicon.ico') }}" />
  <!-- Google fonts -->
  <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,900%7CRoboto+Slab:300,400%7CRoboto+Mono:400" />
  <!-- AppUI CSS stylesheets -->
  <link rel="stylesheet" id="css-font-awesome" href="{{ asset('assets/css/font-awesome.css') }}" />
  <link rel="stylesheet" id="css-ionicons" href="{{ asset('assets/css/ionicons.css') }}" />
  <link rel="stylesheet" id="css-bootstrap" href="{{ asset('assets/css/bootstrap.css') }}" />
  <link rel="stylesheet" id="css-app" href="{{ asset('assets/css/app.css') }}" />
  <link rel="stylesheet" id="css-app-custom" href="{{ asset('assets/css/app-custom.css') }}" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
              <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#header-navbar-collapse" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout" data-action="sidebar_toggle">
                <span class="sr-only">Toggle drawer</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <span class="navbar-page-title">

                Discharge &ndash; Certificate
              </span>
            </div>

            <div class="collapse navbar-collapse" id="header-navbar-collapse">
              <ul class="nav navbar-nav navbar-right navbar-toolbar hidden-sm hidden-xs">
                <li>
                  <a href="#" onclick="App.initHelper( 'print-page' );"><i class="ion-printer m-r-xs"></i> <span>Print</span></a>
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
        <div class="container-fluid p-y-md">
          <div class="card">
            <div class="row">
              <div class="card-block">
                <div class="col-md-12">
                  <div class="pull-left">
                    <blockquote>
                      <h3 class="text-center">Discharge Certificate</h3><hr>
                      <img src="{{ asset('assets/img/photos/0_1.png') }}" height="25px;" width="60px;" alt="">
                      <p><small><b>Discharge ID: {{$discharge->id}} </b></small>
                    <p>
                      <p class="text-center"> <small>This is notify that the following information has been taken from the original record
                        of the Discharge which is registered by maa hospital</small> </p> <br>
                        <h6>Pateint information......</h6>
                        <b>Pateint Id: </b>{{$discharge->p_id}} <br>
                        <b>Name: </b>{{$discharge->name}} <br> <b>Sex: </b>{{$discharge->gender}} <br>
                        <b>Age: </b>{{$discharge->age}} Year <br>
                        <b>Guardian Name: </b>{{$discharge->g_name}} <br> <b>Relation: </b> {{$discharge->relation}} <br>
                        <b>Phone: </b>{{$discharge->phone}} <br>
                        <b>Address: </b>{{$discharge->address}}<hr>
                        <h6>Additional information......</h6>
                        <b>Bed/Cabin: </b>{{$discharge->cabin_no}}<br>
                        <b>Addmistion Date & Time: </b>{{$discharge->addmission_date}} at {{$discharge->addmission_time}} <br>
                        <b>Discharge Date & Time: </b>{{$discharge->discharge_date}} at {{$discharge->discharge_time}} <br>
                        <b>Diagnosis: </b>{{$discharge->diagnosis}} <br>
                        <b>Consultant: </b>{{$discharge->discharge_doctor_name->doctor_name}} <br>

                        <br><br>
                        <img src="{{ asset('assets/img/photos/bill.png') }}"  alt="">
                        <p><small><b>Issue Date: {{$discharge->created_at}} </b></small></P>
                    </p><br>
                  </blockquote>
                  </div>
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

  <div class="app-ui-mask-modal"></div>

  <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
  <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script src="{{ asset('assets/js/app-custom.js') }}"></script>

</body>

</html>
