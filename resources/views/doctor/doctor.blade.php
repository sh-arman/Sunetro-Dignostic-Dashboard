<!DOCTYPE html>

<html class="app-ui">

<head>
  <!-- Meta -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
  <!-- Document title -->
  <title>Maa Hospital || Doctor's</title>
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
              <button class="pull-left hidden-lg hidden-md navbar-toggle" type="button" data-toggle="layout" data-action="sidebar_toggle">
                <span class="sr-only">Toggle drawer</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </button>
              <span class="navbar-page-title">All Doctor's</span>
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
          <div class="card-header">
            <h4>#All Doctor's Here...</h4>
            <ul class="card-actions">
              <li>
                <a href="{{route('create_doctors')}}"><i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Add New</a>
              </li>
            </ul>
          </div>
          <div class="row">
            @php($i=1)
            @foreach ($doctor as $doctor)
              <div class="col-sm-6 col-lg-4">
                <div class="card">
                  <ul class="card-actions">
                    <li class="dropdown">
                      <button type="button" data-toggle="dropdown"><i class="ion-more">&nbsp;&nbsp;</i></button>
                      <ul class="dropdown-menu dropdown-menu-right">
                        <li>
                          <a href="{{ route('detail_doctors', $doctor->id)}}"><i class="fa fa-user"></i>&nbsp;&nbsp;&nbsp; Profile</a>
                        </li>
                        <li>
                          <a href="{{ route('edit_doctors', $doctor->id)}}"><i class="fa fa-pencil-square-o"></i>&nbsp;&nbsp;&nbsp; Edit</a>
                        </li>
                        <li>
                          <a href="" onclick="if(confirm('Do you want to delete this record ?'))event.preventDefault(); document.getElementById('delete-{{$doctor->id}}').submit();" class="fa fa-trash-o">&nbsp;&nbsp;&nbsp;Delete</a>
                          <form id="delete-{{$doctor->id}}" method="post" action="{{route('delete_doctors',$doctor->id)}}" style="display: none;">
                              @csrf
                              @method('DELETE')
                          </form>
                        </li>
                      </ul>
                    </li>
                  </ul>
                  <div class="card-block clearfix">
                    <div class="pull-right">
                      @if ($doctor->picture)
                        <img class="img-avatar" src="{{ asset('/image/' . $doctor->picture)}}" alt="" />
                        <p class="h6 profile-title m-t m-b-xs">ID: D-{{ $doctor->id }}</p>
                      @else
                      <img class="img-avatar" src="{{ asset('assets/img/avatars/doc.jpg' )}}" alt="" />
                      <p class="h6 profile-title m-t m-b-xs">ID: D-{{ $doctor->id }}</p>
                      @endif
                    </div>
                    <div class="pull-left">
                      <p class="h6 profile-title m-t m-b-xs">{{$doctor->doctor_name}}</p>
                      <p class="small text-muted">{{$doctor->specialist}}</p>
                      <p class="small text-muted">+88 {{$doctor->phone}}</p>
                      <p>
                        @if($doctor->status =='Active')         
                        <span class="label m-r-xs" style=" background-color: green;">{{ $doctor->status }}</span>     
                        @else
                            <span class="label m-r-xs" style=" background-color: red;">{{ $doctor->status }}</span>   
                        @endif
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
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

  <div class="app-ui-mask-modal"></div>

  @jquery
  @toastr_js
  @toastr_render
  <!-- AppUI Core JS: jQuery, Bootstrap, slimScroll, scrollLock and App.js -->
  <script src="{{ asset('assets/js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.slimscroll.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.scrollLock.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/jquery.placeholder.min.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script src="{{ asset('assets/js/app-custom.js') }}"></script>

  <!-- Page Plugins -->
</body>

</html>
