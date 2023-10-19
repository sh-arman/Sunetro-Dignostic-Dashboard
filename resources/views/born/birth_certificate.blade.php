<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
  <!-- Document title -->
  <title>Sunetro Dignostic Centre|| Birth Certificate </title>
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
  @toastr_css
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

                Birth &ndash; Certificate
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
                      <h3 class="text-center">Birth Certificate</h3><hr>
                      <img src="{{ asset('assets/img/photos/0_1.png') }}" height="25px;" width="60px;" alt="">
                      <p><small><b>Newborn ID: BC-{{$born->id}} </b></small>
                    <p>
                      <p class="text-center"> <small>This is notify that the following information has been taken from the original record
                        of the birth which is registered by maa hospital</small> </p> <br>
                        <h6>Newborn Baby information......</h6>
                        <b>Name: </b>{{$born->name}}<br> <b>Sex: </b>{{$born->gender}}  Weight: {{$born->weight}}<br>
                        <b>Date & time Of Birth: </b>{{$born->birth_date}} at <b>{{$born->birth_time}} PM</b> <hr>
                        <h6>Parents information......</h6>
                        <b>Mother Pateint ID: </b>{{$born->mother_patient_id}} <br> <b>Mother Name: </b> {{$born->m_name}}<br>
                        <b>Mother NID: </b>{{$born->m_nid}} <br> <b>Nationality: </b>{{$born->m_nationality}} || <b>Religion: </b>{{$born->m_religion}} <br>
                        <b>Father NID: </b>{{$born->f_name}} <br> <b>Nationality: </b>{{$born->f_nationality}} || <b>Religion: </b>{{$born->f_religion}} <br>
                        <b>Present Address: </b>{{$born->pre_address}}<br>
                        {{-- <b>Present Address: </b>Village : {{$born->pre_village}} P.O : {{$born->pre_p_o}}Upazila: {{$born->pre_upazila}}District: {{$born->pre_district}}<br> --}}
                        <b>Permanent Address: </b>{{$born->per_address}}<br>
                        {{-- <b>Permanent Address: </b>Village : {{$born->per_village}}P.O : {{$born->per_p_o}} Upazila: {{$born->per_upazila}} District: {{$born->per_district}} --}}

                        <br><br>
                        <img class="pull-right" src="{{ asset('assets/img/logo/logo2.jpeg') }}"  alt="">
                        <p><small><b>Issue Date: {{$born->c_date}} </b></small></P>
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
  @jquery
  @toastr_js
  @toastr_render

  <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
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
